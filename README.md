# SaaS POS - Sistema Multi-tenant con Integración FEL (Guatemala)

Sistema de Punto de Venta (POS) multi-tenant para Guatemala con integración a **Ecofactura** para facturación electrónica (FEL).

## 🚀 Características

- **Multi-tenant**: Múltiples tiendas/clientes desde una sola instalación
- **Roles**: Superadmin (Owner), Tenant Admin, Staff/Cajero
- **POS**: Punto de venta simple e intuitivo
- **FEL**: Integración completa con Ecofactura para facturación electrónica
- **Validación NIT**: Verificación de NIT en tiempo real con el SAT

## 🏗️ Arquitectura

### Capas del Sistema

```
┌─────────────────────────────────────────────────────────────┐
│                    OWNER (Superadmin)                       │
│  - Gestionar todos los tenants                              │
│  - Aprobar/Suspender tenants                                │
│  - Crear usuarios de tenant                                 │
│  - Modo soporte (entrar como tenant)                        │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                    TENANT (Tienda)                          │
│  - Productos                                                │
│  - Clientes                                                 │
│  - Ventas (POS)                                            │
│  - Configuración FEL                                        │
│  - Reportes                                                 │
└─────────────────────────────────────────────────────────────┘
```

### Multi-tenant

Implementación simple usando `tenant_id` en todas las tablas de negocio:

- **tenants**: Tabla central de tenants
- **users**: `tenant_id` nullable (superadmin no tiene tenant)
- **products, customers, sales, sale_items, electronic_documents**: Siempre tienen `tenant_id`
- Middleware `TenantScope` para aislar datos por tenant

### Roles

| Rol | Descripción |
|-----|-------------|
| `superadmin` | Acceso global, no limitado por tenant |
| `tenant_admin` | Administra su tienda |
| `staff` | Solo operaciones POS |

## 📦 Estructura de Base de Datos

### Tablas Principales

- **tenants**: Información de cada tienda/cliente
- **users**: Usuarios con rol y tenant_id
- **products**: Inventario por tenant
- **customers**: Clientes por tenant
- **sales**: Ventas con información fiscal
- **sale_items**: Detalle de ventas
- **electronic_documents**: Documentos FEL (FACT)
- **tenant_fel_configs**: Configuración de Ecofactura por tenant

## 🔌 Integración Ecofactura (FEL)

### Flujo de Facturación

```
Venta → Generar XML (stdTWS) → Envolver en SOAP → Enviar a Ecofactura → Procesar respuesta
```

### Endpoints

| Ambiente | URL Base |
|----------|----------|
| Pruebas | `http://pruebas.ecofactura.com.gt:8080/fel` |
| Producción | `https://ecofactura.com.gt/fel` |

### 1. Validación de NIT (Consulta Receptor)

Verifica si un NIT existe y está vigente en el registro del SAT.

```
GET /areceptorinfo?Cliente={CLIENTE}&Usuario={USUARIO}&Clave={CLAVE}&Receptorid={NIT}
```

**Ejemplo:**
```
http://pruebas.ecofactura.com.gt:8080/fel/areceptorinfo?Cliente=TEST_CLIENT&Usuario=TEST_USER&Clave=TEST_PASS&Receptorid=1234567-8
```

**Respuestas:**
- **Éxito**: XML con información del contribuyente
- **Error 1050**: NIT no válido según SAT
- **Error 1051**: NIT no encontrado en SAT

### 2. Certificación de Documento (FACT)

Envía una factura electrónica para certificación.

```
POST /adocumento
Content-Type: text/xml; charset=UTF-8
SOAPAction: FELaction/ADOCUMENTO.Execute
```

**Estructura del Request (SOAP):**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:fel="FEL">
    <soapenv:Header/>
    <soapenv:Body>
        <fel:Documento.Execute>
            <fel:Cliente>TU_CLIENTE</fel:Cliente>
            <fel:Usuario>TU_USUARIO</fel:Usuario>
            <fel:Clave>TU_CLAVE</fel:Clave>
            <fel:Nitemisor>TU_CLIENTE</fel:Nitemisor>
            <fel:Xmldoc><![CDATA[...XML DE FACTURA...]]></fel:Xmldoc>
        </fel:Documento.Execute>
    </soapenv:Body>
</soapenv:Envelope>
```

**XML de Factura (stdTWS):**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<stdTWS xmlns="FEL">
    <TrnEstNum>1</TrnEstNum>
    <TipTrnCod>FACT</TipTrnCod>
    <TrnNum>1</TrnNum>
    <TrnFec>2024-01-15</TrnFec>
    <MonCod>GTQ</MonCod>
    <TrnBenConNIT>12345678</TrnBenConNIT>
    <TrnExp>0</TrnExp>
    <TrnExento>0</TrnExento>
    <TrnFraseTipo>0</TrnFraseTipo>
    <TrnEscCod>0</TrnEscCod>
    <TrnEFACECliCod></TrnEFACECliCod>
    <TrnEFACECliNom>Nombre Cliente</TrnEFACECliNom>
    <TrnEFACECliDir>Dirección Cliente</TrnEFACECliDir>
    <TrnObs>0</TrnObs>
    <TrnEmail>email@cliente.com</TrnEmail>
    <stdTWSD>
        <stdTWS.stdTWSCIt.stdTWSDIt>
            <TrnLiNum>1</TrnLiNum>
            <TrnArtCod>PROD001</TrnArtCod>
            <TrnArtNom>Producto</TrnArtNom>
            <TrnCan>1.000000</TrnCan>
            <TrnVUn>11.200000</TrnVUn>
            <TrnUniMed>UNI</TrnUniMed>
            <TrnVDes>0</TrnVDes>
            <TrnArtBienSer>B</TrnArtBienSer>
            <TrnArtImpAdiCod>0</TrnArtImpAdiCod>
            <TrnArtImpAdiUniGrav>0</TrnArtImpAdiUniGrav>
        </stdTWS.stdTWSCIt.stdTWSDIt>
    </stdTWSD>
</stdTWS>
```

**Campos clave del XML:**
- `TrnEstNum`: Código de establecimiento (normalmente 1)
- `TipTrnCod`: Tipo de documento = FACT (factura)
- `TrnNum`: Número interno de la transacción
- `TrnFec`: Fecha de la factura (YYYY-MM-DD)
- `MonCod`: Moneda = GTQ (Quetzal)
- `TrnBenConNIT`: NIT del receptor (sin guiones)
- `TrnEFACECliNom`: Nombre del cliente
- `TrnEFACECliDir`: Dirección del cliente
- `stdTWSD`: Detalle de items

**Respuesta de certificación:**

```xml
<Respuesta>
    <uuid>XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX</uuid>
    <serie>ABC</serie>
    <numero>12345</numero>
    <FechaCertificacion>2024-01-15T10:30:00</FechaCertificacion>
</Respuesta>
```

**Códigos de Error Comunes:**
| Código | Descripción |
|--------|-------------|
| 1 |Error en formato XML |
| 101 | NIT emisor no válido |
| 102 | NIT receptor no válido |
| 103 | XML mal formado |
| 1050 | NIT no válido según SAT |
| 1051 | NIT no encontrado en SAT |

### Estructura de Clases

```
App\Services\Fel\
├── FelProviderInterface.php      # Interface para providers FEL
├── EcofacturaFelProvider.php     # Implementación de Ecofactura
│   ├── validateNit()             # Valida NIT en SAT
│   ├── certifyDocument()        # Certifica documento FACT
│   └── generateXml()             # Genera XML (delega al builder)
├── EcofacturaXmlBuilder.php      # Construye XML stdTWS
│   └── build()                   # Genera XML de factura
└── FelService.php                # Orquestador del proceso
    ├── processFelSale()          # Procesa venta FEL completa
    └── validateNit()             # Valida NIT
```

## 💻 Flujo de Ventas

### Venta Local
1. Seleccionar productos
2. Elegir "Venta Local"
3. Guardar venta
4. NO se envía a Ecofactura

### Venta FEL
1. Seleccionar productos
2. Elegir "Factura FEL"
3. Guardar venta
4. Crear `ElectronicDocument` (pending)
5. Generar XML stdTWS
6. Envolver en SOAP (Documento.Execute)
7. Enviar a Ecofactura (`/adocumento`)
8. Extraer respuesta del SOAP
9. Actualizar estado (certified/failed)

## 🛠️ Instalación

```bash
# Instalar dependencias
composer install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Migraciones
php artisan migrate

# Seeders (datos de prueba)
php artisan db:seed
```

## 👤 Credenciales de Prueba

```
Superadmin: admin@saaspos.gt / password
Tenant Demo: admin@tiendademo.gt / password
Tenant Pendiente: admin@elsabor.gt / password
```

## 📋 Rutas

| Ruta | Descripción |
|------|-------------|
| `/` | Welcome page |
| `/login` | Login |
| `/dashboard` | Dashboard tenant |
| `/owner/tenants` | Gestión de tenants (superadmin) |
| `/products` | Productos |
| `/customers` | Clientes |
| `/sales` | Ventas |
| `/sales/create` | Nueva venta (POS) |
| `/fel-configs` | Configuración FEL |

## 📄 Pendientes / Mejoras Futuras

- [ ] Descarga de XML certificado
- [ ] Descarga de PDF de factura
- [ ] Anulación de documentos
- [ ] Notas de crédito
- [ ] Reportes de ventas por período
- [ ] Inventario básico

## 📝 Licencia

MIT