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
Venta → Generar XML (stdTWS) → Enviar a Ecofactura → Procesar respuesta
```

### XML Estructura (stdTWS)

```xml
<stdTWS xmlns="FEL">
  <Trn*>
    <IdDoc>
      <TipTrnCod>FACT</TipTrnCod>
      <TrnFec>2024-01-15T10:30:00</TrnFec>
    </IdDoc>
    <Emisor>
      <NITEmi>1234567-8</NITEmi>
      <NomEmi>Nombre Tienda</NomEmi>
    </Emisor>
    <Receptor>
      <NITRec>9876543-2</NITRec>
      <NomRec>Cliente</NomRec>
    </Receptor>
    <Items>
      <Item>
        <DescProd>Producto</DescProd>
        <Cantidad>1</Cantidad>
        <MontoItem>10.00</MontoItem>
      </Item>
    </Items>
    <Totales>
      <MonTotal>11.20</MonTotal>
    </Totales>
  </Trn*>
</stdTWS>
```

### Tipos Documentales Soportados

- **FACT**: Factura electrónica

### Validación de NIT

Endpoint para validar NIT en tiempo real:

```
http://pruebas.ecofactura.com.gt:8080/fel/areceptorinfo?wsdl
```

Parámetros:
- `Cliente`: ID de cliente
- `Usuario`: Usuario API
- `Clave`: Clave API
- `Receptorid`: NIT a validar

Respuestas:
- **Éxito**: XML con información del receptor
- **Error 1050**: NIT no válido según SAT
- **Error 1051**: NIT no encontrado en SAT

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
5. Generar XML
6. Enviar a Ecofactura
7. Actualizar estado (certified/failed)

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

- [ ] Endpoint de certificación (consultar estado)
- [ ] Generación de PDF de factura
- [ ] Descarga de XML certificado
- [ ] Anulación de documentos
- [ ] Notas de crédito
- [ ] Reportes de ventas por período
- [ ] Inventario básico

## 📝 Licencia

MIT