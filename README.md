# 🤝 Aakam Workforce Solution Website

A custom WordPress theme I designed and developed for **Aakam Workforce Solution**, a workforce company in Chennai offering B2B services, recruitment, training, HRMS, CRM and operations tracking software, business operations and business consulting. The client runs the whole site from WordPress with no coding: they publish blogs, edit pages, services and FAQs, and read enquiries, and every change is live on the website straight away.

## 🚀 Live Website

🔗 [**https://aakamworkforcesolution.com**](https://aakamworkforcesolution.com)

---

## 👨‍💻 My Role

I built this project end to end as the developer:

- 📋 Audited the old website and wrote a detailed report for the client
- 🎨 Designed several UI concepts in the client's logo colours, then built the chosen one
- ⚙️ Built the first version as a static site on Vercel, then rebuilt it as an editable WordPress theme
- 🌐 Set up Hostinger hosting, connected the domain from a second Hostinger account, and set up SSL and the contact email
- 🧪 Tested on desktop, tablet and phone, including colour contrast and sideways scrolling
- 🔁 Made regular design and content updates from client feedback and installed each version live

---

## 📸 Screenshots

### 🏠 Home Page

![Home Page](screenshots/home.png)

### 🧩 Services Page

![Services Page](screenshots/services.png)

### 👥 About Us Page

![About Us Page](screenshots/about.png)

### 📰 Blog Page

![Blog Page](screenshots/blog.png)

### ✉️ Contact Page

![Contact Page](screenshots/contact.png)

### 📱 Mobile View

<img src="screenshots/mobile-home.png" alt="Mobile View" width="320">

---

## ✨ Features

- 🎨 Clean white, brown and yellow design based on the Aakam logo, with the Plus Jakarta Sans font
- 🧩 6 services: B2B Services, Recruitment & Staffing, Training Programs, HRMS | CRM | Operations Tracking Software, Business Operations, Business Consulting
- 🏠 Home page shows the 3 main services (B2B, Recruitment and HRMS); the Services page shows all 6
- 📝 Services and FAQs are their own sections in wp-admin, so the client adds, edits or reorders them without touching page layouts
- ☑️ A "Hide from the Home page" tickbox on each service, so the client picks which boxes the Home page shows
- 🔢 Service order controlled from WordPress and used everywhere: Home, Services page, footer and the contact form
- 👥 "Who we serve" section for startups, SMEs, corporates, schools and colleges
- ❓ FAQ section on the Home page with category filter buttons (General, Job seekers, Contact & support)
- 🖼️ Gallery page showing the services in action
- 📰 Blog with categories, featured images, automatic read time and "More articles" on each post
- ✉️ Built-in contact form that saves every enquiry in WordPress and emails it to info@aakamworkforcesolution.com, with an optional second inbox
- 🛡️ Spam protection without puzzles: hidden trap field, security check and rate limit
- 📥 Private "Enquiries" section in wp-admin with the sender's contact details
- 📞 Call, WhatsApp, email, office address, LinkedIn and Instagram on the contact page, FAQ help box and footer
- 💬 Floating WhatsApp button
- 🔐 Sign In page with separate messages for job seekers and employers
- ⚙️ "Aakam settings" in the Customizer: phone, WhatsApp, email, address, social links, home page heading and buttons, and Google Analytics
- 🧱 Extra block styles for the editor: brown, yellow and dark cards, small labels and big numbers
- 🚀 First-time setup that creates every page, service, FAQ, sample blog post and menu automatically
- 🔍 SEO: page titles, Google Analytics (GA4) and business schema with the office address
- 🔒 Security headers and comments turned off by default
- ✨ Animations switched off for "reduce motion" users
- 📌 Sticky header, phone menu, current page underlined in yellow
- 📱 Fully responsive on phone, tablet and desktop

---

## 📝 Managing the Website

Everything is done in WordPress, no code needed:

| Task | Where in WordPress |
|---|---|
| Write, edit, schedule or delete a blog | Posts |
| Edit page text and images | Pages |
| Add, edit or reorder services | Services |
| Choose which services show on the Home page | Services → edit a service → "Hide this service from the Home page" |
| Add or edit FAQs | FAQs |
| Read contact form enquiries | Enquiries |
| Change phone, WhatsApp, email, address or social links | Appearance → Customize → Aakam settings → Contact details |
| Change the Home page heading and buttons | Appearance → Customize → Aakam settings → Home page top section |
| Change the menus | Appearance → Menus |

---

## 🛠️ Tech Stack

- WordPress (classic theme)
- PHP
- HTML
- CSS
- JavaScript
- MySQL
- Google Analytics (GA4)
- LiteSpeed Cache
- Hostinger hosting
- Git and WP-CLI

---

## 📦 Installation

1. Download or clone this repository:

```bash
git clone https://github.com/VIJAYAKRISHNANJ/AakamWorforceSolutionsWebsite.git
```

2. Copy the `wp-theme/aakam` folder into `wp-content/themes/aakam`, or zip the `aakam` folder and upload it in **Appearance → Themes → Add New → Upload Theme**.
3. In WordPress, go to **Appearance → Themes** and activate **Aakam Workforce Solution**.
4. On first activation the theme creates the pages, services, FAQs, sample blog posts and menus by itself.

---

## 🚢 Deployment

Each new version is zipped, uploaded to the server and installed with a backup of the previous version kept:

```bash
unzip aakam-theme.zip -d aakam-stage
cp -a aakam-stage/aakam/. wp-content/themes/aakam/
wp litespeed-purge all
```

---

## 📁 Project Structure

```text
wp-theme/aakam/
├── assets/
│   ├── css/
│   │   ├── editor.css
│   │   ├── site.css
│   │   └── wp.css
│   ├── images/
│   └── js/
│       └── site.js
├── inc/
│   ├── contact-form.php
│   ├── customizer.php
│   ├── icons.php
│   ├── migrate.php
│   ├── post-types.php
│   ├── seed.php
│   ├── seed-content.php
│   ├── setup.php
│   └── template-tags.php
├── template-parts/
│   └── post-grid.php
├── 404.php
├── archive.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── home.php
├── index.php
├── page.php
├── page-contact.php
├── page-services.php
├── page-signin.php
├── search.php
├── single.php
└── style.css
```

The repository root also keeps the first static version of the site (HTML, CSS and JavaScript) that ran on Vercel, and the `screenshots/` folder used in this README.

---

## 📊 How It Works

1. 📝 Write or edit content in WordPress
2. 🎨 The Aakam theme lays it out in the white, brown and yellow design
3. ⚡ LiteSpeed Cache clears itself and the change is live in seconds
4. ✉️ Visitors send enquiries through the contact form, call, WhatsApp, email or social links
5. 📥 Enquiries arrive by email at info@aakamworkforcesolution.com and are saved in WordPress

---

## 🎯 Project Purpose

The Aakam Workforce Solution website presents the company's services, shares hiring, HR and career tips through the blog, and turns visitors into enquiries from both employers and job seekers, while staying simple enough to run without a developer.

---

## 📞 Client

- 🌐 Website: [aakamworkforcesolution.com](https://aakamworkforcesolution.com)
- 📸 Instagram: [@aakamworkforcesolution](https://www.instagram.com/aakamworkforcesolution/)
- 💼 LinkedIn: [Aakam Workforce Solution](https://www.linkedin.com/company/aakam-workforce-solution/)
- 💬 WhatsApp: [Chat with us](https://wa.me/919629402221)

---

## 👨‍💻 Author

**Vijaya Krishnan J**

- GitHub: [https://github.com/VIJAYAKRISHNANJ](https://github.com/VIJAYAKRISHNANJ)

---

The site content and brand belong to Aakam Workforce Solution. This code is shared with the client's permission as part of my portfolio.

⭐ If you found this project useful, consider giving it a star!
