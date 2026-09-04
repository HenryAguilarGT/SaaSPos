# Análisis técnico de la integración FEL con Ecofactura

Fecha del análisis: 2026-09-03. Alcance: código fuente, migraciones, configuración, rutas, vistas, pruebas y documentación presentes en este repositorio. No se hicieron llamadas a Ecofactura ni se modificó la implementación.

## 0. Resumen ejecutivo y criterio de evidencia

### Hechos comprobados en código

- La certificación **no es un mock**: `EcofacturaFelProvider` ejecuta un `POST` real mediante `Illuminate\Support\Facades\Http` a `{base_url}/fel/adocumento` (`app/Services/Fel/EcofacturaFelProvider.php:69-74,98-105`).
- La consulta de NIT **no usa `SoapClient` ni un WSDL**. Es un `GET` a `{base_url}/fel/areceptorinfo`, con las credenciales y el NIT como parámetros de query (`app/Services/Fel/EcofacturaFelProvider.php:26-35`). La petición de documentar una “llamada SOAP de NIT” no coincide con la implementación.
- La certificación sí arma manualmente un sobre SOAP 1.1 y coloca el XML de factura escapado dentro de `fel:Xmldoc` (`app/Services/Fel/EcofacturaFelProvider.php:77-95`). No usa la extensión SOAP de PHP.
- Venta, detalles, creación de documento FEL y llamada remota ocurren síncronamente dentro de una transacción de base de datos (`app/Http/Controllers/Tenant/SaleController.php:164-228`; `app/Services/Fel/FelService.php:40-78`). No hay jobs, events o listeners FEL.
- No hay idempotencia, bloqueo, `requestId`, índice único por venta/documento ni control contra doble clic. Existe riesgo alto de ventas duplicadas y riesgo de certificación remota sin registro local ante una caída posterior al éxito remoto.
- No se descarga ni almacena XML certificado o PDF del certificador. La impresión es una vista HTML y `window.print()`, no FPDF (`app/Http/Controllers/Tenant/SaleController.php:240-247`; `resources/views/tenant/sales/print.blade.php:111-116`). No existe QR.

### Evidencia insuficiente / no comprobada

- Que las URLs respondan actualmente, que las credenciales de un tenant sean válidas o que una factura haya sido aceptada en pruebas o producción: **NO COMPROBADO**.
- URL de producción: sólo aparece en documentación interna como `https://ecofactura.com.gt/fel` (`docs/ECOFACTURA_INTEGRACION.md:10-16,372-378`); no está fijada ni seleccionada por `environment` en el código. Debe considerarse **documentada, no verificada**.
- La forma exacta de todas las respuestas de Ecofactura y la lista completa de códigos: **NO ENCONTRADO**. El repositorio sólo contiene ejemplos manuales y parsers tolerantes mediante regex.

### Hallazgos críticos antes de portar

1. El formulario no restringe `invoice_mode`; el controlador toma el valor sin validarlo aunque la columna sea enum (`SaleController.php:144-166,193-203`).
2. `should_send_to_sat` se guarda `true` antes de certificar y vuelve a `true` después del éxito; no representa con fiabilidad “enviado” (`SaleController.php:202`; `FelService.php:64-67`).
3. La llamada remota se realiza dentro de la transacción SQL y no configura timeout, retry ni idempotency key (`FelService.php:40-78`; `EcofacturaFelProvider.php:69-74`).
4. El XML no contiene totales ni desglose explícito de IVA; sólo convierte cada precio base a precio con IVA mediante una tasa global inferida (`EcofacturaXmlBuilder.php:50-62,82-97`).
5. `TrnArtBienSer` siempre es `B`, aunque el catálogo sí tiene `is_service`; los servicios serán declarados como bienes (`EcofacturaXmlBuilder.php:59`; `resources/views/tenant/sales/create.blade.php:134-143`).
6. Las credenciales se almacenan en texto plano y la vista de edición vuelve a colocar la clave en el HTML (`TenantFelConfig.php:10-19`; `resources/views/tenant/fel-configs/edit.blade.php:18-20`).
7. No existen restricciones únicas sobre `electronic_documents.sale_id`, `uuid` o `(provider, uuid)` (`2024_01_01_000007_create_electronic_documents_table.php:11-30`).
8. Las pruebas no pasan: `php artisan test` dio 13 fallos y 2 pruebas aprobadas; todos los fallos observados nacen en `ALTER TABLE ... MODIFY` sobre SQLite (`database/migrations/2026_04_22_060000_expand_electronic_document_payload_columns.php:8-12`). Por ello las pruebas FEL no llegaron a sus aserciones.

## 1. Flujo completo de una venta FEL

```mermaid
flowchart TD
    U[Usuario elige Factura FEL y envía formulario] --> V[SaleController::store valida cliente/items]
    V --> TX[DB::transaction exterior]
    TX --> C[Resolver/crear cliente]
    C --> CALC[Leer precios del servidor; subtotal + IVA 12% + total]
    CALC --> S[INSERT sales]
    S --> I[INSERT sale_items]
    I -->|invoice_mode = fel| FS[FelService::processFelSale]
    FS --> CFG[Buscar configuración FEL activa]
    CFG --> ITX[DB::transaction anidada]
    ITX --> X[Construir stdTWS]
    X --> D[INSERT electronic_documents pending]
    D --> HTTP[POST SOAP a /fel/adocumento]
    HTTP --> P{UUID extraíble?}
    P -->|sí| OK[UPDATE documento certified + UUID/serie/número; sent_to_sat_at]
    P -->|no| FAIL[UPDATE documento failed + error/respuesta]
    OK --> R[Redirect sales.show + iframe de impresión]
    FAIL --> R
    HTTP -->|excepción capturada por provider| FAIL
    CFG -->|sin configuración: excepción| E[Controller captura y retorna redirect; la venta puede confirmarse]
```

1. La pantalla `resources/views/tenant/sales/create.blade.php:5-6,42-51,130-132` envía por POST el formulario con CSRF a `sales.store`. El JavaScript elimina filas vacías y comprueba superficialmente que quede una fila (`:434-475`), pero no deshabilita el botón tras el primer submit.
2. La ruta resource está bajo `auth` y middleware `tenant` (`routes/web.php:25-25,47-59`). No existe endpoint API separado para certificar.
3. `SaleController::store()` elimina items vacíos y valida cliente, producto y cantidad dentro del tenant (`app/Http/Controllers/Tenant/SaleController.php:135-160`). No valida `invoice_mode`.
4. Abre `DB::transaction` (`:164`). `resolveCustomerId()` usa cliente existente o crea uno a partir de NIT/nombre/dirección (`:329-360`). Esta creación está dentro de la misma transacción.
5. Vuelve a cargar cada producto desde base de datos, usa `products.price`, calcula `lineTotal = price * qty` y acumula subtotal (`:169-187`). El precio enviado por el navegador no es confiado.
6. Aplica una tasa fija `0.12`: `tax_amount = subtotal * 0.12`; `total = subtotal + tax_amount` (`:189-191`). Crea `sales` como `completed`, con `invoice_mode` y `should_send_to_sat = true` si se eligió FEL (`:193-203`).
7. Crea cada `sale_item` mediante la relación, con descripción, cantidad, precio base y total base (`:205-213`). No guarda `product_id`; la tabla tampoco lo define (`database/migrations/2024_01_01_000006_create_sale_items_table.php:11-19`).
8. Para FEL llama síncronamente a `FelService::processFelSale()` (`SaleController.php:215-217`). Laravel inyecta `FelService` por resolución automática de clase concreta en el constructor (`:20-25`); no hay binding personalizado (`app/Providers/AppServiceProvider.php:11-23`).
9. `FelService` busca la primera configuración activa del tenant si no recibió una (`app/Services/Fel/FelService.php:29-38`; relación en `app/Models/Tenant.php:75-82`). No hay orden explícito ni restricción DB que garantice una sola activa.
10. Dentro de otra `DB::transaction`, genera el XML y crea un `electronic_documents` `pending` con el XML sin el sobre SOAP (`FelService.php:40-50`). La transacción anidada usa savepoint/semántica del driver dentro de la exterior.
11. `EcofacturaXmlBuilder::build()` obtiene tenant, cliente e items por relaciones Eloquent, arma el XML por concatenación y escape `htmlspecialchars` (`app/Services/Fel/EcofacturaXmlBuilder.php:21-68`).
12. `EcofacturaFelProvider::certifyDocument()` arma el endpoint y el sobre SOAP, y hace el POST real (`app/Services/Fel/EcofacturaFelProvider.php:98-105`).
13. El parser busca `<Respuesta>`, lo decodifica y trata como éxito cualquier cuerpo del que pueda extraer un UUID, ya sea en elementos `uuid/serie/numero` o en atributos de `DTE` con dos órdenes concretos (`:126-147,167-177,197-226`). No comprueba `response->successful()` salvo el caso especial 404.
14. En éxito actualiza UUID, serie, número, hora, estado y respuesta cruda; actualiza la venta con `sent_to_sat_at` (`FelService.php:54-67`). En fallo guarda estado, código, mensaje y respuesta (`:68-74`). El fallo devuelto normalmente **no lanza excepción**, así que el usuario recibe “Venta creada exitosamente” aunque el documento esté `failed` (`SaleController.php:225-227`).
15. Sólo falta de configuración u otra excepción que escape del servicio llega al `catch` del controlador (`:215-221`). Como el `catch` devuelve un `RedirectResponse` desde el callback en vez de relanzar, la transacción exterior termina normalmente y confirma la venta.
16. La redirección activa un iframe oculto hacia `sales.print` (`resources/views/tenant/sales/show.blade.php:79-88`). `SaleController::print()` carga relaciones y retorna HTML (`SaleController.php:240-247`). La vista llama a `window.print()` y presenta metadatos FEL si existen (`resources/views/tenant/sales/print.blade.php:106-116,150-160,184-188`).

## 2. Arquitectura de la integración

| Componente | Responsabilidad comprobada | Acoplamientos |
|---|---|---|
| `FelProviderInterface` | Contrato de `validateNit`, `certifyDocument` y `generateXml` (`app/Services/Fel/FelProviderInterface.php:7-14`). | Tipos `App\Models\Sale`; arrays sin DTO ni excepciones tipadas. No se inyecta por interfaz. |
| `EcofacturaXmlBuilder` | Construcción del XML `stdTWS`, normalización NIT/código y precio unitario con impuesto (`app/Services/Fel/EcofacturaXmlBuilder.php:21-104`). | Eloquent `Sale`, lazy/eager relationships, `TenantFelConfig` (aunque el builder no lee ninguna propiedad de config), Carbon vía cast de fecha. Importa `Str` pero no lo usa (`:7`). |
| `EcofacturaFelProvider` | GET de NIT, generación XML delegada, SOAP manual de certificación, envío HTTP, logging y regex de respuesta (`app/Services/Fel/EcofacturaFelProvider.php:26-254`). | Laravel HTTP client y Log; modelos Eloquent; helpers `htmlspecialchars`, regex y JSON. |
| `FelService` | Selección de config, creación/actualización del documento y venta (`app/Services/Fel/FelService.php:16-88`). | Eloquent, `DB`, `now()`. Construye directamente `EcofacturaFelProvider`; no usa el contenedor para el proveedor. |
| `SaleController` | Validación HTTP, cliente, cálculos, persistencia, invocación síncrona y vistas (`app/Http/Controllers/Tenant/SaleController.php:50-247`). | Request/Auth/DB/Rule/Carbon/Eloquent/Blade. `FelService` sí se autoinyecta como clase concreta. |
| `FelConfigController` | CRUD por tenant y desactivación lógica de otras configs al activar una (`app/Http/Controllers/Tenant/FelConfigController.php:13-100`). | Auth, Eloquent y autorización manual. No usa transacción al desactivar/crear o desactivar/actualizar. |
| Modelos | Relaciones y casts: `Sale` (`app/Models/Sale.php:11-55`), `SaleItem` (`app/Models/SaleItem.php:10-32`), `ElectronicDocument` (`app/Models/ElectronicDocument.php:10-52`), `Tenant` (`app/Models/Tenant.php:10-82`), `TenantFelConfig` (`app/Models/TenantFelConfig.php:10-27`). | Eloquent y convenciones de tablas/foreign keys. |

Resolución: el contenedor de Laravel crea automáticamente `FelService` para `SaleController`; el servicio hace `new EcofacturaFelProvider` (`FelService.php:16-19`). No existe binding `FelProviderInterface -> EcofacturaFelProvider`, factory por `provider`, ni selección por `environment`. El campo `provider` se guarda pero el flujo siempre usa Ecofactura.

Configuración: las credenciales y `base_url` viven por tenant en DB, administradas por `FelConfigController` y vistas (`resources/views/tenant/fel-configs/create.blade.php:5-38`; `edit.blade.php:5-40`). `config/services.php:1-38` y `.env.example:1-65` no contienen FEL. El enum `environment` es informativo: la URL ingresada manda.

## 3. Conexión real con Ecofactura

| Dato | Resultado verificable |
|---|---|
| Implementación real o mock | Cliente HTTP real; no `Http::fake()` en las pruebas. Operatividad externa no comprobada. |
| URL de pruebas | Default y seed/vistas: `http://pruebas.ecofactura.com.gt:8080`; el código añade `/fel` (`EcofacturaFelProvider.php:58-67`; `DatabaseSeeder.php:92-100`; `fel-configs/create.blade.php:23`). Certificación final: `http://pruebas.ecofactura.com.gt:8080/fel/adocumento`; NIT: `/fel/areceptorinfo`. Es HTTP sin TLS. |
| URL de producción | `https://ecofactura.com.gt/fel` sólo en `docs/ECOFACTURA_INTEGRACION.md:12-16,372-378`. En código ejecutable: **NO ENCONTRADO**. |
| Protocolo certificación | HTTP POST con XML SOAP 1.1 construido manualmente (`EcofacturaFelProvider.php:69-95`). |
| Operación remota | Elemento `fel:Documento.Execute`; endpoint `/adocumento`; `SOAPAction: FELaction/ADOCUMENTO.Execute`. |
| Headers | `Content-Type: text/xml; charset=UTF-8` y `SOAPAction` anterior (`:71-74`). Los defaults del cliente Laravel/Guzzle pueden añadir otros headers, no definidos aquí. |
| Autenticación | En el cuerpo: `Cliente=[ECOFACTURA_CLIENTE]`, `Usuario=[ECOFACTURA_USUARIO]`, `Clave=[ECOFACTURA_CLAVE]`, `Nitemisor` igual a Cliente (`:79-92`). No hay Authorization header, firma o token. |
| Parámetros | Los cuatro anteriores y `Xmldoc`, que contiene el XML escapado como texto, no CDATA. El ejemplo de documentación que muestra CDATA (`docs/...:69-82`) **no refleja exactamente el builder real**. |
| Timeout conexión/total | **NO ENCONTRADO**. Se heredan defaults de Laravel/Guzzle; no deben presumirse al portar. |
| Retry/backoff | **NO ENCONTRADO**. |
| Validación SSL | No se desactiva ni configura; para HTTPS aplicaría el comportamiento predeterminado del cliente. Pruebas usa HTTP y no tiene TLS. CA/certificados: **NO ENCONTRADO**. |
| Request ID/idempotency | **NO ENCONTRADO**. |
| Estado HTTP | Sólo 404 tiene manejo específico (`:109-124`). 4xx/5xx distintos de 404 pasan al parser. |
| Respuesta de éxito | El parser acepta `<Respuesta>...<uuid>U</uuid><serie>S</serie><numero>N</numero>...</Respuesta>` o un `<DTE>` con atributos `NumeroAutorizacion`, `Numero`, `Serie` en dos órdenes (`:167-177,197-226`). Envolvente exacta real: no comprobada. |
| Respuesta de error | Busca `<Error ... Codigo="N">`, `<faultcode>`, o texto `Error: N`; en otro caso `UNKNOWN` (`:180-195`). `faultstring` se usa como mensaje (`:173-175`). |
| Códigos | Implementados: NIT 1050, 1051; certificación especial local `ENDPOINT_NOT_FOUND`, `NETWORK_ERROR`, `UNKNOWN`, y cualquier dígito extraído. La documentación enumera 1, 101, 102, 103, 1050, 1051 (`docs/...:193-203`), pero no hay test/contrato que los compruebe. |

Sobre SOAP exacto construido (secretos sustituidos):

```xml
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:fel="FEL"><soapenv:Header/><soapenv:Body><fel:Documento.Execute><fel:Cliente>[ECOFACTURA_CLIENTE]</fel:Cliente><fel:Usuario>[ECOFACTURA_USUARIO]</fel:Usuario><fel:Clave>[ECOFACTURA_CLAVE]</fel:Clave><fel:Nitemisor>[ECOFACTURA_CLIENTE]</fel:Nitemisor><fel:Xmldoc>&lt;?xml version=&quot;1.0&quot; encoding=&quot;UTF-8&quot;?&gt;...</fel:Xmldoc></fel:Documento.Execute></soapenv:Body></soapenv:Envelope>
```

Advertencia: `validateNit()` envía la clave en la URL/query y el entorno de pruebas usa HTTP, lo que expone credenciales a intermediarios, proxies y logs de acceso.

## 4. XML completo realmente construido

Ejemplo anonimizado para venta 42, cliente con NIT `1234567-K`, un artículo base Q100.00, subtotal Q100.00, IVA Q12.00 y total Q112.00. El resultado real es una sola línea; se indenta sólo para lectura.

```xml
<?xml version="1.0" encoding="UTF-8"?>
<stdTWS xmlns="FEL">
  <TrnEstNum>1</TrnEstNum>
  <TipTrnCod>FACT</TipTrnCod>
  <TrnNum>42</TrnNum>
  <TrnFec>2026-09-03</TrnFec>
  <MonCod>GTQ</MonCod>
  <TrnBenConNIT>1234567K</TrnBenConNIT>
  <TrnExp>0</TrnExp>
  <TrnExento>0</TrnExento>
  <TrnFraseTipo>0</TrnFraseTipo>
  <TrnEscCod>0</TrnEscCod>
  <TrnEFACECliCod></TrnEFACECliCod>
  <TrnEFACECliNom>CLIENTE ANONIMIZADO</TrnEFACECliNom>
  <TrnEFACECliDir>CIUDAD DE GUATEMALA</TrnEFACECliDir>
  <TrnObs>0</TrnObs>
  <TrnEmail></TrnEmail>
  <stdTWSD>
    <stdTWS.stdTWSCIt.stdTWSDIt>
      <TrnLiNum>1</TrnLiNum>
      <TrnArtCod>ProductoAnonimo</TrnArtCod>
      <TrnArtNom>Producto Anónimo</TrnArtNom>
      <TrnCan>1.000000</TrnCan>
      <TrnVUn>112.000000</TrnVUn>
      <TrnUniMed>UNI</TrnUniMed>
      <TrnVDes>0</TrnVDes>
      <TrnArtBienSer>B</TrnArtBienSer>
      <TrnArtImpAdiCod>0</TrnArtImpAdiCod>
      <TrnArtImpAdiUniGrav>0</TrnArtImpAdiUniGrav>
    </stdTWS.stdTWSCIt.stdTWSDIt>
  </stdTWSD>
</stdTWS>
```

Fuente de todos los elementos (`EcofacturaXmlBuilder.php:21-68`):

| Elemento | Fuente tabla.columna / variable | Obligatorio según código | Formato/regla |
|---|---|---|---|
| `stdTWS@xmlns` | literal | Sí, siempre | `FEL` |
| `TrnEstNum` | `tenants.establishment_code`; fallback `1` | Sí, siempre emitido | string escapado |
| `TipTrnCod` | literal | Sí | `FACT` |
| `TrnNum` | `sales.id`; fallback `1` | Sí | entero convertido a string |
| `TrnFec` | `sales.sale_date` | Sí | `Y-m-d`; requiere cast datetime |
| `MonCod` | literal | Sí | `GTQ` |
| `TrnBenConNIT` | `customers.nit` vía `Sale::customer` | Sí | elimina todo excepto alfanumérico; vacío/null -> `CF`; conserva mayúsculas/minúsculas originales |
| `TrnExp` | literal | Sí | `0`; no calcula exportación |
| `TrnExento` | literal | Sí | `0`; no admite líneas exentas |
| `TrnFraseTipo` | literal | Sí | `0` |
| `TrnEscCod` | literal | Sí | `0` |
| `TrnEFACECliCod` | literal vacío | Sí, elemento vacío | Sin fuente |
| `TrnEFACECliNom` | `customers.name`; fallback `CONSUMIDOR FINAL` | Sí | texto XML escapado |
| `TrnEFACECliDir` | `customers.address`; fallback `Ciudad` | Sí | texto XML escapado |
| `TrnObs` | literal | Sí | `0` |
| `TrnEmail` | `$customer?->email`; fallback vacío | Sí, elemento emitido | `customers` no tiene columna ni fillable `email` (`Customer.php:11-16`; migración customers `:11-18`), por lo que normalmente vacío |
| `stdTWSD` | contenedor de `sales.items` | Sí | Puede quedar vacío si se invoca builder fuera del controlador; builder no valida |
| `TrnLiNum` | índice del iterable + 1 | Sí por línea | entero secuencial |
| `TrnArtCod` | `sale_items.description` | Sí | elimina no alfanuméricos, primeros 50 caracteres; fallback `ITEM`; no usa SKU/product_id |
| `TrnArtNom` | `sale_items.description` | Sí | XML escapado |
| `TrnCan` | `sale_items.qty` | Sí | decimal fijo con 6 posiciones |
| `TrnVUn` | `sale_items.unit_price * (1 + sales.tax_amount/sales.subtotal)` | Sí | decimal fijo con 6 posiciones |
| `TrnUniMed` | literal | Sí | `UNI` |
| `TrnVDes` | literal | Sí | `0`; descuentos no soportados |
| `TrnArtBienSer` | literal | Sí | `B`; ignora `products.is_service` |
| `TrnArtImpAdiCod` | literal | Sí | `0` |
| `TrnArtImpAdiUniGrav` | literal | Sí | `0` |

“Obligatorio” arriba significa que el builder siempre lo emite; el repositorio no contiene XSD/WSDL que permita afirmar obligatoriedad en el contrato oficial de Ecofactura.

### Cálculos e IVA

- `subtotal = Σ(products.price × qty)` y `line_total = price × qty` (`SaleController.php:172-187`).
- `descuentos = 0`; no hay columnas ni entradas para descuentos.
- `monto gravable`: no se guarda ni emite directamente. Por inferencia del cálculo, el subtotal es la base gravable.
- `IVA = subtotal × 0.12` y `total = subtotal + IVA` (`:189-191`). La tasa nominal de 12% coincide con la tasa general usada en Guatemala, pero el modelo presupone que `products.price` **no incluye IVA**.
- `exentos = 0` y `TrnExento=0`; no hay clasificación tributaria.
- El XML no emite subtotal, IVA ni total: sólo precio unitario inclusivo. `getTaxRate()` calcula `tax_amount/subtotal` y cada `TrnVUn = unit_price × (1+tasa)` (`EcofacturaXmlBuilder.php:82-97`).
- Persistencia: columnas `DECIMAL(10,2)` redondean/ajustan a dos decimales, pero PHP calcula con valores numéricos/floats y no llama `round()` antes del insert. XML formatea a seis decimales. La suma de líneas inclusivas redondeadas a 6 puede diferir del `sales.total` redondeado a 2.
- Si subtotal o impuesto es <= 0, la tasa XML pasa a 0 aunque haya circunstancias fiscales diferentes (`:82-89`).
- Veredicto: el 12% está aplicado coherentemente para **precios netos totalmente gravados**, pero la implementación no cubre precios ya inclusivos, exenciones, descuentos, servicios diferenciados ni reglas de redondeo fiscal. No hay XSD/test de aceptación que demuestre que el documento cumple FEL Guatemala.

## 5. Base de datos requerida

### Esquema funcional existente

| Tabla | Columnas relevantes | Claves/índices/relaciones |
|---|---|---|
| `tenants` | `id`, `name`, `slug`, `nit` nullable, `legal_name`, `trade_name`, `address`, `establishment_code`, estado y timestamps (`database/migrations/2024_01_01_000001_create_tenants_table.php:11-24`); `phone` agregado después (`2026_04_17_000001_add_phone_to_tenants_table.php:9-13`) | PK `id`; UNIQUE `slug`. No unique NIT. Emisor XML sólo usa `establishment_code`; impresión usa nombre/NIT/dirección/teléfono. |
| `tenant_fel_configs` | `id`, `tenant_id`, `provider`, `cliente`, `usuario`, `clave`, `base_url`, enum `environment`, `is_active`, timestamps (`2024_01_01_000002_create_tenant_fel_configs_table.php:11-21`) | FK tenant cascade. Sin índice único para config activa; secretos sin cifrado/cast encrypted. |
| `customers` | `id`, `tenant_id`, `name`, `nit`, `address`, timestamps (`2024_01_01_000004_create_customers_table.php:11-18`) | FK tenant cascade. Sin unique `(tenant_id,nit)`; posible duplicación por formato/carrera. No `email`. |
| `sales` | `id`, tenant/customer, `sale_date`, DECIMAL(10,2) subtotal/tax/total, status, invoice_mode, `should_send_to_sat`, `sent_to_sat_at`, timestamps (`2024_01_01_000005_create_sales_table.php:11-25`) | FKs; índice `(tenant_id,sale_date)`. Sin request/idempotency key. |
| `sale_items` | `id`, sale/tenant, description, qty/unit_price/line_total DECIMAL(10,2), timestamps (`2024_01_01_000006_create_sale_items_table.php:11-19`) | FKs cascade; sin índices explícitos/unique; sin product_id, impuesto, descuento, exento, tipo bien/servicio o unidad. |
| `electronic_documents` | `id`, tenant/sale, provider, document_type, request/response, uuid, series, number, certified_at, status, error fields, timestamps (`2024_01_01_000007_create_electronic_documents_table.php:11-30`) | FKs cascade; índices no únicos `(tenant_id,status)` y `uuid`. Payload/error pasan a MySQL MEDIUMTEXT (`2026_04_22_060000...:8-12`); number a BIGINT UNSIGNED (`2026_04_22_060100...:8-10`). |

### Restricciones necesarias para una migración robusta (propuesta, no existentes)

- UNIQUE `electronic_documents(provider, uuid)` cuando UUID no sea null.
- Según la política elegida, UNIQUE `electronic_documents(sale_id, document_type)` para impedir más de una certificación FACT por venta, o tabla de intentos separada y una única “emisión lógica”.
- UNIQUE `sales(tenant_id, client_request_id)` con token generado al abrir el formulario/AJAX.
- UNIQUE normalizado para una sola config activa por tenant (o activación transaccional con locking).
- Índices `electronic_documents(sale_id)`, `sale_items(sale_id)` y, para recuperación, `(tenant_id, provider, status)`.
- Guardar `request_id`, hash canónico del XML, contador de intento, timestamps de inicio/fin, HTTP status y estado `unknown` para timeouts posteriores al envío.
- Cifrar `clave` en reposo y nunca devolverla al navegador. Separar tabla de intentos/respuestas si se requiere auditoría inmutable.

Estas restricciones no pueden añadirse sin definir antes cómo Ecofactura trata un `TrnNum` repetido; eso es **NO ENCONTRADO**.

## 6. Errores, transacciones e idempotencia

| Escenario | Comportamiento actual |
|---|---|
| Ecofactura no responde / timeout | Sin timeout explícito. Una excepción del cliente se convierte en `NETWORK_ERROR`; el documento queda `failed` y se confirma la venta (`EcofacturaFelProvider.php:156-163`; `FelService.php:68-78`). Si el servidor certificó pero se perdió la respuesta, queda incertidumbre y un reintento puede duplicar. |
| HTTP 404 | `ENDPOINT_NOT_FOUND`, guarda raw response (`EcofacturaFelProvider.php:109-124`). |
| Otro HTTP 4xx/5xx | Se intenta parsear como si fuera respuesta normal; si no hay UUID queda failed, código extraído o UNKNOWN (`:126-155`). |
| XML/JSON inválido | No usa parser XML/JSON para certificación; regex falla y produce `UNKNOWN`, con mensaje limpiado. JSON sólo se prettifica para log (`:229-252`). |
| NIT rechazado | Sólo detecta la palabra exacta `ERROR` y luego 1050/1051 (`:35-48`). No revisa status HTTP ni JSON/XML estructural. En lookup devuelve 404 JSON (`SaleController.php:110-117`). No se vuelve a validar obligatoriamente al guardar. |
| Documento rechazado | `ElectronicDocument.status=failed`, error y raw response. El controller recibe un documento normalmente, no excepción, y muestra flash de éxito de venta (`FelService.php:68-77`; `SaleController.php:225-227`). |
| Venta ya certificada | No se comprueba. Una invocación directa a `processFelSale` crea otro documento y vuelve a enviar. |
| Doble clic/doble POST | Dos transacciones independientes crean dos ventas, dos detalles y dos certificaciones. CSRF no es idempotencia; el JS no bloquea submit (`create.blade.php:462-475`). |
| Reintento | No existe endpoint/job/UI de retry. Una llamada manual repite envío sin reutilizar ID ni consultar estado. |
| Excepción antes/durante servicio | Si escapa hasta el catch de `SaleController`, se devuelve redirect dentro de la transacción y ésta confirma cambios (`SaleController.php:164,215-228`). |
| Error DB después de éxito remoto | La transacción puede revertir localmente, pero Ecofactura no puede revertirse. Se pierde asociación local y reintentar es peligroso. |

Hay transacción exterior para cliente/venta/items/certificación y otra anidada para documento (`SaleController.php:164-228`; `FelService.php:40-78`). Mantener una transacción abierta durante red es problemático. Propuesta portable: confirmar venta + outbox/intento `pending` primero; enviar fuera de la transacción; aplicar respuesta en una transacción corta con compare-and-set y unique keys. Un timeout debe resultar `unknown`, no `failed`, hasta consultar al certificador. La API actual no ofrece consulta comprobada.

Los logs incluyen la respuesta cruda completa (`EcofacturaFelProvider.php:130-134`); no incluyen explícitamente el request con clave, pero las respuestas podrían contener datos fiscales sensibles.

## 7. Impresión, XML certificado y PDF

- Representación impresa: Blade HTML `resources/views/tenant/sales/print.blade.php`; botón `window.print()` (`:111-116`) y autoimpresión con `window.print()` al final (`:184-188`). No hay FPDF ni paquete PDF en `composer.json:8-20`.
- UUID/serie/número: extraídos por regex de respuesta y guardados en `electronic_documents` (`EcofacturaFelProvider.php:197-226`; `FelService.php:54-62`). Se muestran en detalle (`resources/views/tenant/sales/show.blade.php:53-74`) y ticket (`print.blade.php:150-160`).
- XML enviado: se conserva en `request_xml`; la UI no ofrece descarga.
- XML certificado: **NO ENCONTRADO** como campo, extracción, endpoint o descarga. `response_raw` puede contenerlo incidentalmente, pero el código no lo identifica ni expone.
- PDF certificado de Ecofactura: **NO ENCONTRADO**.
- Recuperación por UUID: **NO ENCONTRADO**.
- Código QR: **NO ENCONTRADO**.
- Anulación FEL: marcar `sales.status=cancelled` sólo cambia la base local (`SaleController.php:259-267`); no anula ante Ecofactura/SAT.

Para FPDF en el sistema destino, el ticket debe reconstruirse desde venta/items/emisor y los metadatos certificados. No debe llamarse “PDF certificado” salvo que Ecofactura lo devuelva o exista una representación normativa verificada.

## 8. Validación de NIT

### Contrato realmente implementado

```http
GET {BASE_URL_NORMALIZADA}/fel/areceptorinfo
  ?Cliente=[ECOFACTURA_CLIENTE]
  &Usuario=[ECOFACTURA_USUARIO]
  &Clave=[ECOFACTURA_CLAVE]
  &Receptorid=1234567K
```

Fuente: `app/Services/Fel/EcofacturaFelProvider.php:26-33,58-67`.

- WSDL: **NO ENCONTRADO**.
- Operación SOAP: **NO EXISTE EN CÓDIGO** para NIT.
- Headers explícitos: **NO ENCONTRADO** para este GET.
- Parámetros: `Cliente`, `Usuario`, `Clave`, `Receptorid`, todos query params.
- Respuesta exacta: **NO ENCONTRADO**. Se trata como string opaco. Si contiene `ERROR` + `1050`, inválido; `ERROR` + `1051`, no encontrado; otro `ERROR`, unknown; sin `ERROR`, válido y se retorna todo el cuerpo (`:35-48`). Esto puede clasificar como válida una página HTML de error sin esa palabra.
- El controlador aplana HTML/XML y toma la primera línea como nombre (`SaleController.php:368-381`). No hay parser de contribuyente.
- CF: el endpoint AJAX rechaza vacío o `CF` con 422 y no llama Ecofactura (`SaleController.php:57-65`). En facturación, cliente null se convierte directamente a `CF` (`EcofacturaXmlBuilder.php:71-80`).
- Indisponibilidad: una excepción sube desde `validateNit`; el controlador responde 422 con el mensaje de excepción (`SaleController.php:97-107`), potencialmente revelando detalles internos. No hay fallback, cache o retry.
- Códigos conocidos por código: 1050 y 1051. Los demás: `unknown`.

## 9. Dependencias para trasladar la integración

### PHP reutilizable con adaptación mínima

- Algoritmos de `EcofacturaXmlBuilder`: concatenación, `htmlspecialchars(ENT_XML1|ENT_QUOTES)`, normalización y `number_format`. Deben recibir DTO/arrays en vez de Eloquent.
- Construcción del sobre SOAP de `EcofacturaFelProvider::buildAdocumentoRequest()`.
- Reglas regex actuales de `extractSoapResponse`, `extractErrorCode`, `extractCertificationData` y limpieza de mensajes. Se recomienda sustituirlas por DOM/XPath seguro, manteniendo tests con fixtures.

### Código acoplado a Laravel que debe adaptarse

- `Sale`, `SaleItem`, `Tenant`, `Customer`, `TenantFelConfig`, `ElectronicDocument` y relaciones/casts Eloquent -> consultas PDO/procedimientos/DTO.
- `Http` -> cURL o cliente PSR-18; `Log` -> logger del sistema; `DB::transaction` -> PDO transactions; `now()` -> fecha controlada.
- `Request::validate`, `Auth`, `Rule`, route model binding, middleware, redirects/JSON -> endpoints AJAX y capa de autorización destino.
- Blade/`route()`/sesiones -> templates propios y FPDF.

### Composer y extensiones

- Requerido actualmente: PHP `^8.3`, Laravel Framework `^13` (`composer.json:8-12`). Laravel aporta el HTTP client sobre sus dependencias transitivas.
- Para el port PHP tradicional no hay paquete Ecofactura comprobado. Se puede usar cURL nativo; Guzzle sería opcional, no exigido por el código portable.
- Extensiones mínimas propuestas: `ext-curl` para HTTP, `ext-dom` y/o `ext-simplexml` para XML robusto, `ext-mbstring` para texto, `ext-pdo` + `pdo_mysql` para DB, `openssl`/CA del sistema para HTTPS. `ext-soap` **no es necesaria para reproducir el código actual**, pues el SOAP se arma manualmente; sólo sería necesaria si un WSDL oficial futuro lo exige.
- FPDF será una dependencia separada del sistema destino; no existe aquí.

### Variables/configuración requerida

El repositorio no define variables FEL en `.env.example:1-65`; actualmente todo reside en `tenant_fel_configs`. Para un contrato portable se requieren, por tenant o configuración segura:

```text
ECOFACTURA_BASE_URL
ECOFACTURA_CLIENTE
ECOFACTURA_USUARIO
ECOFACTURA_CLAVE
ECOFACTURA_ENVIRONMENT
ECOFACTURA_CONNECT_TIMEOUT   # nueva, no existente
ECOFACTURA_TIMEOUT           # nueva, no existente
ECOFACTURA_VERIFY_TLS        # nueva, debe ser true en producción
```

Además: NIT/datos del emisor, código de establecimiento y zona horaria `America/Guatemala`. Nunca registrar ni interpolar los secretos en mensajes.

## 10. Contrato portable independiente de Laravel

Tipos recomendados:

```php
interface FelGateway
{
    public function validateNit(string $nit): NitValidationResult;
    public function buildInvoiceXml(SaleData $sale): string;
    public function certify(string $xml, string $requestId): CertificationResult;
    public function parseCertificationResponse(HttpResponseData $response): CertificationResult;
    public function getCertifiedDocument(string $uuid): CertifiedDocument;
    public function voidDocument(string $uuid, string $reason): VoidResult;
}
```

| Operación | Entrada | Salida | Excepciones/estado |
|---|---|---|---|
| `validateNit($nit)` | NIT string; normalizar de forma explícita. `CF` debe resolverse localmente. | DTO `{valid, normalizedNit, legalName?, raw?, providerCode?}` | `InvalidArgumentException`; `TransportException`; `ProviderProtocolException`. Implementable con el GET comprobado. |
| `buildInvoiceXml($sale)` | DTO inmutable con request/venta, fecha, emisor, receptor, líneas y semántica tributaria explícita. | XML UTF-8 + opcional hash SHA-256. | `ValidationException`, `XmlBuildException`. Basado en builder existente, corrigiendo bienes/servicios, impuestos y redondeos. |
| `certify($xml,$requestId)` | XML validado y request ID único persistido antes del envío. | `CertificationResult {status: certified|rejected|unknown, uuid?, series?, number?, raw, httpStatus?}` | `TransportException` sólo cuando se sabe que no se envió; si pudo enviarse, retornar/registrar `unknown`. Ecofactura no recibe `requestId` en el código actual: usarlo localmente; soporte remoto **NO ENCONTRADO**. |
| `parseCertificationResponse($response)` | Status, headers y body sin procesar. | DTO anterior con código/mensaje normalizados. | `ProviderProtocolException` si no es parseable. Debe usar XML namespace-aware, no sólo regex. |
| `getCertifiedDocument($uuid)` | UUID validado. | `CertifiedDocument {uuid, certifiedXml?, pdfBytes?, metadata}` | `NotSupportedException` en la implementación actual: endpoint/operación **NO ENCONTRADO**. No inventar URL. |
| `voidDocument($uuid,$reason)` | UUID y motivo auditado. | `VoidResult` | `NotSupportedException` en la implementación actual: soporte remoto **NO ENCONTRADO**. `SaleController::destroy` no equivale a anulación FEL. |

Separación sugerida: `InvoiceXmlBuilder` puro; `EcofacturaHttpClient`; `CertificationResponseParser`; repositorios PDO; `FelApplicationService` que coordine estados; `ReceiptRenderer` FPDF. `certify` no debe insertar ventas ni controlar UI.

## 11. Inventario de rutas, UI, colas y pruebas

- Rutas: lookup GET `sales/customer-lookup`, impresión GET `sales/{sale}/print`, resource sales y resource fel-configs (`routes/web.php:55-59`). Todas bajo sesión web, auth y tenant; no hay `routes/api.php` en el inventario.
- AJAX: `fetch` del lookup NIT con `Accept: application/json` y `X-Requested-With` (`resources/views/tenant/sales/create.blade.php:381-431`). Certificación no es AJAX.
- Vistas FEL: `tenant/fel-configs/{index,create,edit}.blade.php`; ventas `create`, `index`, `show`, `print`, `print-index`; resumen owner en `resources/views/owner/tenants/show.blade.php:51-65`.
- Jobs/queues/events/listeners FEL: **NO ENCONTRADO**. Existe migración estándar de jobs y `QUEUE_CONNECTION=database`, pero ninguna clase FEL queued (`database/migrations/0001_01_01_000002_create_jobs_table.php`; `.env.example:38`).
- Transportes: sólo `Http::get` y `Http::...->post` en `EcofacturaFelProvider.php:28,71-74`. `SoapClient`, WSDL, cURL directo y Guzzle directo: **NO ENCONTRADO**.
- Tests FEL: `tests/Unit/FelServiceTest.php:22-67` sólo inspecciona fragmentos del XML; `:69-87` sólo verifica casts/config. No prueba provider, HTTP fake, respuestas, errores, idempotencia, cálculos/redondeos, impresión, recuperación o anulación.
- `tests/Feature/TenantIsolationTest.php:92-105` sólo prueba flags/modelo de invoice mode. `tests/Feature/StaffPermissionsTest.php:28-39` prueba acceso a configuración, no integración.
- Resultado ejecutado el 2026-09-03: 15 tests, 2 pasaron y 13 fallaron antes de lógica por sintaxis MySQL `MODIFY` aplicada a SQLite. Referencia raíz: `database/migrations/2026_04_22_060000_expand_electronic_document_payload_columns.php:10`; la migración siguiente tiene la misma incompatibilidad (`2026_04_22_060100_expand_electronic_document_number_column.php:10`).

## 12. Hechos, inferencias y faltantes consolidados

### Hechos

- Hay envío HTTP real, síncrono, con SOAP manual para certificar.
- Se persisten request XML, raw response y metadatos básicos.
- La UI imprime HTML propio y muestra el primer documento relacionado.
- IVA fijo 12%, aplicado sobre precios tratados como base sin IVA.

### Inferencias (requieren validación con manual/ambiente oficial)

- El `stdTWS` parece ser el formato esperado por la integración heredada de Ecofactura; no hay XSD en el repo.
- Los ejemplos de `docs/ECOFACTURA_INTEGRACION.md` parecen documentación escrita para este código, no capturas probadas; incluso difieren en CDATA frente a escape XML.
- `TrnNum=sales.id` parece actuar como correlativo local, pero no hay prueba de unicidad global/multi-tenant aceptada por Ecofactura.

### Funcionalidad faltante / NO ENCONTRADA

- WSDL y SOAP para NIT; endpoint ejecutable de producción; selección automática de ambiente.
- Timeout, retry, circuit breaker, request ID remoto, consulta de estado e idempotencia.
- Descarga/almacenamiento de XML certificado, PDF certificado y QR.
- Anulación FEL, notas de crédito/débito u otros DTE.
- XSD/schema validation, firma local, validación estructurada de respuesta.
- Descuentos, exentos, exportaciones, frases, impuestos adicionales y servicios correctos.
- Pruebas del transporte y fixtures de respuestas reales anonimizadas.

## 13. Recomendación de migración por prioridad

1. Obtener del proveedor el manual vigente, XSD, URLs y contratos de pruebas/producción; comprobar especialmente NIT, consulta por UUID, anulación e idempotencia.
2. Congelar fixtures anonimizados de éxito, rechazo, SOAP Fault, HTML error y timeout; crear tests antes de portar.
3. Definir semántica de precios (netos o IVA incluido) y redondeo por línea/documento con contabilidad.
4. Implementar esquema con unique keys, request ID y estado `unknown`; nunca mantener una transacción PDO durante la red.
5. Portar builder/transport/parser como piezas separadas y después conectar procedimientos almacenados, AJAX y FPDF.
6. Ejecutar certificaciones controladas en sandbox. Sólo después de evidencia externa declarar la integración lista para producción.
