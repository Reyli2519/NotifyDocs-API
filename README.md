# NotifyDocs API · Comprobantes Digitales y Alertas

![Vista previa de NotifyDocs API](docs/cover.jpg)

Servicio **REST API JSON** y consola web construida con **Laravel** para emisión automática de comprobantes digitales con numeración correlativa (`REC-YYYY-XXXX`), cálculo de IVA y despacho de alertas por correo y WhatsApp.

## Endpoints REST v1
- `GET /api/v1/comprobantes` — Lista todos los comprobantes emitidos en formato JSON.
- `POST /api/v1/comprobantes` — Emite un nuevo comprobante, calcula subtotal/IVA/total y genera el payload de webhook (`HTTP 201`).
- `GET /api/v1/comprobantes/{receiptNumber}` — Consulta un comprobante individual por su número correlativo.

## Instalación local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Autor
Desarrollado por **BitacoraWeb** — [reyliandersongonzalezdiaz@gmail.com](mailto:reyliandersongonzalezdiaz@gmail.com)
