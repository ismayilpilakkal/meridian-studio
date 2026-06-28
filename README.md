#  Meridian Studio WordPress Theme

![WordPress](https://img.shields.io/badge/WordPress-6.0+-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)
![Status](https://img.shields.io/badge/Status-Active-success.svg)

A custom, responsive WordPress theme crafted specifically for Meridian Studio. This theme provides a tailored frontend experience with dedicated templates for services, contact, studio showcase, and standard blogging functionality.

##  Live Demo
Check out the live preview of the theme here: **[Meridian Studio Demo](https://ismayil.freehosting.dev/wp)**

---

##  Features
* **Custom Page Templates:** Dedicated layouts for Services, Contact, and Studio pages.
* **Optimized Asset Delivery:** Cleanly enqueued JavaScript and CSS via `functions.php`.
* **Developer Friendly:** Well-structured core files ready for further fullstack development and customization.
* **Fully Responsive:** Designed to look great on desktop, tablet, and mobile devices.


---

##  File Structure & Included Templates

The theme is built using standard WordPress template hierarchy:

* `front-page.php` - Custom homepage layout.
* `home.php` - Blog index template for latest posts.
* `single.php` - Single post template for individual blog entries.
* `page-services.php` - Custom template for the Services page.
* `page-contact.php` - Custom template for the Contact page.
* `template-studio.php` - Specialized custom studio page template.
* `header.php` - Global header, containing `<head>` and top navigation.
* `footer.php` - Global footer, containing closing tags and footer widgets.
* `functions.php` - Theme setup, menu registration, and script/style enqueuing.
* `style.css` - Main stylesheet and theme meta information.

---

##  Development Notes

* **Styling:** Edit `style.css` for all primary theme styling and to update the theme's meta-information header.
* **JavaScript:** Custom interactive elements are loaded from `js/theme.js`. Ensure you enqueue any new scripts properly in `functions.php`.
* **Functions:** Use `functions.php` to register new navigation menus, enqueue additional styles/scripts, and declare theme support (like post thumbnails or custom logos).

---

##  Author

**Muhammed Ismayil p**

##  License

This project is licensed under the [MIT License](LICENSE) - see the LICENSE file for details.
