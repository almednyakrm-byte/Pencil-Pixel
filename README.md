# Pencil-Pixel

## نظرة عامة
تم إنشاء هذا المشروع تلقائياً باستخدام وكيل الذكاء الاصطناعي المتقدم.

## نوع المشروع
graphic_design

## الوحدات الرئيسية
design_tools, color_palettes, image_editing, vector_graphics

## الجداول في قاعدة البيانات
module, page, permission, page_permission, user, user_permission, design_tool, color_palette, image_editing, vector_graphic

## كيفية التشغيل
1. تأكد من تثبيت Docker و Docker Compose.
2. انتقل إلى مجلد المشروع:
   ```bash
   cd "Pencil-Pixel"
   ```
3. شغل الحاويات:
   ```bash
   docker-compose up -d
   ```
4. افتح المتصفح على: [http://localhost](http://localhost)

## هيكل المشروع
- `database/schema.sql` – مخطط قاعدة البيانات
- `backend/` – واجهة برمجة التطبيقات (PHP)
- `frontend/` – الواجهة الأمامية (PHP + HTML + JS)
- `docker-compose.yml` – تشغيل المشروع بضغطة واحدة

## الصلاحيات المبدئية
- الضيف: ['home', 'image_gallery', 'color_picker']...
- المستخدم: ['home', 'design_studio', 'image_gallery']...
- المدير: ['admin_dashboard', 'design_studio_manage', 'image_gallery_manage']...

## ملاحظات
تم إنشاء هذا المشروع بواسطة وكيل master_agent. يمكنك تعديله يدوياً حسب الحاجة.


## 📧 للتواصل
almednyakrm@gmail.com
