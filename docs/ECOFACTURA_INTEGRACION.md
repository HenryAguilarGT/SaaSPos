# Manual de Integración Ecofactura FEL
## Sistema SaaS POS - Guatemala

---

## 1. Overview

Este documento describe la integración completa con **Ecofactura** para la certificación de facturas electrónicas (FEL) en Guatemala.

### Ambientes

| Ambiente | URL Base |
|----------|----------|
| Pruebas | `http://pruebas.ecofactura.com.gt:8080/fel` |
| Producción | `https://ecofactura.com.gt/fel` |

---

## 2. Endpoints

### 2.1 Validación de NIT

**Consulta si un NIT existe y está vigente en el SAT.**

```
GET /areceptorinfo
```

**Parámetros:**

| Parámetro | Tipo | Descripción |
|------------|------|-------------|
| Cliente | string | ID de cliente Ecofactura |
| Usuario | string | Usuario API |
| Clave | string | Clave API |
| Receptorid | string | NIT a validar (con guion) |

**Ejemplo:**
```
http://pruebas.ecofactura.com.gt:8080/fel/areceptorinfo?Cliente=TU_CLIENTE&Usuario=TU_USUARIO&Clave=TU_CLAVE&Receptorid=3289682-4
```

**Respuestas:**

- **Éxito**: XML con información del contribuyente
- **Error 1050**: NIT no válido según SAT
- **Error 1051**: NIT no encontrado en SAT

---

### 2.2 Certificación de Documento (FACT)

**Envía una factura electrónica para certificación.**

```
POST /adocumento
```

**Headers:**
```
Content-Type: text/xml; charset=UTF-8
SOAPAction: FELaction/ADOCUMENTO.Execute
```

---

## 3. Estructura del Request (SOAP)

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

---

## 4. XML de Factura (stdTWS)

### Estructura Completa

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

### Campos del Header

| Campo | Tipo | Descripción | Ejemplo |
|-------|------|--------------|---------|
| TrnEstNum | string | Código de establecimiento | 1 |
| TipTrnCod | string | Tipo de documento | FACT |
| TrnNum | string | Número interno de transacción | 1 |
| TrnFec | date | Fecha (YYYY-MM-DD) | 2024-01-15 |
| MonCod | string | Código de moneda | GTQ |
| TrnBenConNIT | string | NIT receptor (sin guiones) | 12345678 |
| TrnExp | number | Monto exento | 0 |
| TrnExento | number | Monto exento | 0 |
| TrnFraseTipo | number | Tipo de frase | 0 |
| TrnEscCod | number | Código especial | 0 |
| TrnEFACECliCod | string | Código cliente | (vacío) |
| TrnEFACECliNom | string | Nombre del cliente | Juan Pérez |
| TrnEFACECliDir | string | Dirección del cliente | Zona 10, Guatemala |
| TrnObs | string | Observaciones | 0 |
| TrnEmail | string | Email del cliente | email@cliente.com |

### Campos de Items (stdTWSD)

| Campo | Tipo | Descripción |
|-------|------|-------------|
| TrnLiNum | number | Número de línea |
| TrnArtCod | string | Código del artículo |
| TrnArtNom | string | Nombre del artículo |
| TrnCan | number | Cantidad (6 decimales) |
| TrnVUn | number | Valor unitario IVA incluido (6 decimales) |
| TrnUniMed | string | Unidad de medida (UNI) |
| TrnVDes | number | Valor de descuento |
| TrnArtBienSer | string | B = Bien, S = Servicio |
| TrnArtImpAdiCod | string | Código impuesto adicional |
| TrnArtImpAdiUniGrav | number | Impuesto adicional por unidad |

### Notas Importantes

1. **NIT del receptor**: Sin guiones, solo números
2. **Consumidor Final**: Usar "CF" como NIT
3. **Precios con IVA**: El campo `TrnVUn` debe llevar el precio IVA incluido
4. **6 decimales**: Usar `number_format($valor, 6, '.', '')`

---

## 5. Respuesta de Certificación

### Éxito

```xml
<Respuesta>
    <uuid>XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX</uuid>
    <serie>ABC</serie>
    <numero>12345</numero>
    <FechaCertificacion>2024-01-15T10:30:00</FechaCertificacion>
</Respuesta>
```

### Error

```xml
<Respuesta>
    <Error Codigo="101">NIT emisor no válido</Error>
</Respuesta>
```

---

## 6. Códigos de Error

| Código | Descripción |
|--------|-------------|
| 1 | Error en formato XML |
| 101 | NIT emisor no válido |
| 102 | NIT receptor no válido |
| 103 | XML mal formado |
| 1050 | NIT no válido según SAT |
| 1051 | NIT no encontrado en SAT |
| UNKNOWN | Error desconocido |

---

## 7. Implementación en Código

### Estructura de Clases

```
App\Services\Fel\
├── FelProviderInterface.php       # Interface
├── EcofacturaFelProvider.php      # SOAP + HTTP
│   ├── validateNit()              # Valida NIT
│   ├── certifyDocument()          # Certifica FACT
│   └── generateXml()              # Genera XML
├── EcofacturaXmlBuilder.php       # Builder stdTWS
│   └── build()                    # Genera XML
└── FelService.php                  # Orquestador
    ├── processFelSale()           # Procesa venta FEL
    └── validateNit()              # Valida NIT
```

### Proceso de Certificación

1. **Generar XML**: `EcofacturaXmlBuilder::build()` crea el stdTWS
2. **Envolver SOAP**: `EcofacturaFelProvider::buildAdocumentoRequest()` envuelve en SOAP
3. **Enviar**: POST a `/adocumento` con headers SOAP
4. **Procesar respuesta**: Extraer `<Respuesta>` del cuerpo SOAP
5. **Extraer datos**: uuid, serie, número del documento certificado

---

## 8. Postman - Colección de Pruebas

### Validación de NIT

```bash
GET http://pruebas.ecofactura.com.gt:8080/fel/areceptorinfo?Cliente=TEST_CLIENT&Usuario=TEST_USER&Clave=TEST_PASS&Receptorid=3289682-4
```

### Certificación de Factura

```bash
POST http://pruebas.ecofactura.com.gt:8080/fel/adocumento
Content-Type: text/xml; charset=UTF-8
SOAPAction: FELaction/ADOCUMENTO.Execute
```

Body (SOAP con XML dentro):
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
            <fel:Xmldoc><![CDATA[<?xml version="1.0" encoding="UTF-8"?>
<stdTWS xmlns="FEL">
    <TrnEstNum>1</TrnEstNum>
    <TipTrnCod>FACT</TipTrnCod>
    <TrnNum>1</TrnNum>
    <TrnFec>2024-01-15</TrnFec>
    <MonCod>GTQ</MonCod>
    <TrnBenConNIT>32896824</TrnBenConNIT>
    <TrnExp>0</TrnExp>
    <TrnExento>0</TrnExento>
    <TrnFraseTipo>0</TrnFraseTipo>
    <TrnEscCod>0</TrnEscCod>
    <TrnEFACECliCod></TrnEFACECliCod>
    <TrnEFACECliNom>Juan Perez</TrnEFACECliNom>
    <TrnEFACECliDir>Guatemala</TrnEFACECliDir>
    <TrnObs>0</TrnObs>
    <TrnEmail></TrnEmail>
    <stdTWSD>
        <stdTWS.stdTWSCIt.stdTWSDIt>
            <TrnLiNum>1</TrnLiNum>
            <TrnArtCod>PROD1</TrnArtCod>
            <TrnArtNom>Cerveza</TrnArtNom>
            <TrnCan>1.000000</TrnCan>
            <TrnVUn>11.200000</TrnVUn>
            <TrnUniMed>UNI</TrnUniMed>
            <TrnVDes>0</TrnVDes>
            <TrnArtBienSer>B</TrnArtBienSer>
            <TrnArtImpAdiCod>0</TrnArtImpAdiCod>
            <TrnArtImpAdiUniGrav>0</TrnArtImpAdiUniGrav>
        </stdTWS.stdTWSCIt.stdTWSDIt>
    </stdTWSD>
</stdTWS>]]></fel:Xmldoc>
        </fel:Documento.Execute>
    </soapenv:Body>
</soapenv:Envelope>
```

---

## 9. Ejemplo Completo

### Request

```bash
curl -X POST "http://pruebas.ecofactura.com.gt:8080/fel/adocumento" \
  -H "Content-Type: text/xml; charset=UTF-8" \
  -H "SOAPAction: FELaction/ADOCUMENTO.Execute" \
  -d '<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:fel="FEL">
    <soapenv:Header/>
    <soapenv:Body>
        <fel:Documento.Execute>
            <fel:Cliente>TU_CLIENTE</fel:Cliente>
            <fel:Usuario>TU_USUARIO</fel:Usuario>
            <fel:Clave>TU_CLAVE</fel:Clave>
            <fel:Nitemisor>TU_CLIENTE</fel:Nitemisor>
            <fel:Xmldoc><![CDATA[<?xml version="1.0" encoding="UTF-8"?>
<stdTWS xmlns="FEL">
    <TrnEstNum>1</TrnEstNum>
    <TipTrnCod>FACT</TipTrnCod>
    <TrnNum>1</TrnNum>
    <TrnFec>2024-01-15</TrnFec>
    <MonCod>GTQ</MonCod>
    <TrnBenConNIT>32896824</TrnBenConNIT>
    <TrnExp>0</TrnExp>
    <TrnExento>0</TrnExento>
    <TrnFraseTipo>0</TrnFraseTipo>
    <TrnEscCod>0</TrnEscCod>
    <TrnEFACECliCod></TrnEFACECliCod>
    <TrnEFACECliNom>Juan Perez</TrnEFACECliNom>
    <TrnEFACECliDir>Guatemala</TrnEFACECliDir>
    <TrnObs>0</TrnObs>
    <TrnEmail></TrnEmail>
    <stdTWSD>
        <stdTWS.stdTWSCIt.stdTWSDIt>
            <TrnLiNum>1</TrnLiNum>
            <TrnArtCod>PROD1</TrnArtCod>
            <TrnArtNom>Cerveza</TrnArtNom>
            <TrnCan>1.000000</TrnCan>
            <TrnVUn>11.200000</TrnVUn>
            <TrnUniMed>UNI</TrnUniMed>
            <TrnVDes>0</TrnVDes>
            <TrnArtBienSer>B</TrnArtBienSer>
            <TrnArtImpAdiCod>0</TrnArtImpAdiCod>
            <TrnArtImpAdiUniGrav>0</TrnArtImpAdiUniGrav>
        </stdTWS.stdTWSCIt.stdTWSDIt>
    </stdTWSD>
</stdTWS>]]></fel:Xmldoc>
        </fel:Documento.Execute>
    </soapenv:Body>
</soapenv:Envelope>'
```

### Respuesta Exitosa

```xml
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
        <Respuesta>
            <uuid>12345678-1234-1234-1234-123456789012</uuid>
            <serie>FACT</serie>
            <numero>1</numero>
            <FechaCertificacion>2024-01-15T10:30:00-06:00</FechaCertificacion>
        </Respuesta>
    </soap:Body>
</soap:Envelope>
```

---

## 10. Notas Finales

1. **NIT del receptor**: Siempre sin guiones (ej: `32896824` no `3289682-4`)
2. **Consumidor Final**: Usar `CF` como NIT
3. **Precios**:IVA incluido en `TrnVUn`
4. **Moneda**: Siempre `GTQ` (Quetzales)
5. **URL producción**: Sin puerto, usar `https://ecofactura.com.gt/fel`

---

*Documento generado para SaaS POS - Guatemala*
*Versión 1.0 - 2024*