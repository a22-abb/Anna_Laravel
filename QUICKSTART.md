


The Waine website is a modern, responsive website built with pure PHP and HTML5/CSS3. It features 4 main pages with professional design and styling.


✅ **4 Complete Pages:**
1. **Home/Landing** - Hero section, features, and CTA
2. **Products & Services** - Service cards and pricing plans
3. **About Us** - Company info, team profiles, and statistics
4. **Contact Us** - Contact form and business information

✅ **Professional Features:**
- Responsive design (mobile, tablet, desktop)
- Navigation with active page indicators
- Modern CSS styling with animations
- Professional typography and color scheme
- Clean, semantic HTML structure


```bash
cd website
php -S localhost:8000 -t public
```
Then visit: `http://localhost:8000`

1. Website folder is already in `C:\xampp\htdocs\waine\website\`
2. Start Apache from XAMPP Control Panel
3. Visit: `http://localhost/waine/website/public`


- Hero banner with headline and CTA
- 4 feature cards highlighting key benefits
- Call-to-action section

- 6 service cards with icons
- 3 pricing tiers (Starter, Professional, Enterprise)
- Feature comparisons for each plan

- Company story and mission
- Core values section (4 values)
- Team member profiles (4 team members)
- Statistics section (4 metrics)

- Contact information (email, phone, address)
- Business hours
- Contact form with validation
- Social media links
- Embedded Google Map


```
website/
├── public/
│   ├── index.php                 # Router (handles all requests)
│   ├── .htaccess                 # Apache configuration
│   └── css/
│       └── app.css               # All styling (1600+ lines)
├── resources/
│   └── views/
│       ├── landing.blade.php
│       ├── products.blade.php
│       ├── about.blade.php
│       ├── contact.blade.php
│       └── layouts/
│           └── app.blade.php     # Main layout template
└── routes/
    └── web.php                   # Route definitions
```


The website uses a custom PHP router in `public/index.php`:

- `/` → Home page
- `/products` → Products & Services page
- `/about` → About Us page
- `/contact` → Contact Us page

All routes are mapped and the corresponding view is loaded and rendered with the main layout.


Edit the files in `resources/views/`:
- Update text, headings, and descriptions
- Add or remove sections
- Modify form fields in contact page

Edit `resources/css/app.css`:
- Change colors in the CSS variables section
- Modify fonts
- Adjust spacing and layout
- Customize responsive breakpoints

1. Create new file in `resources/views/` (e.g., `blog.blade.php`)
2. Add route in `public/index.php`:
   ```php
   case '/blog':
       Route::$currentRoute = 'blog';
       echo view('blog');
       break;
   ```
3. Add navigation link in `resources/views/layouts/app.blade.php`
4. Create content in the new view file

Edit `resources/views/layouts/app.blade.php`:
- Modify navigation links
- Change active page highlighting
- Update header logo


The website is already set up. Just start Apache and visit the URL.

1. Upload the entire `website` folder to your hosting
2. Configure web server to serve from the `public` directory
3. Ensure proper permissions (755 for directories, 644 for files)
4. Update any hardcoded URLs if needed

Use any FTP client to upload:
```
website/public/*           → /public_html/public/
website/resources/views/*  → /public_html/resources/views/
website/routes/*           → /public_html/routes/
```


Open these URLs to test each page:
- Home: http://localhost:8000/
- Products: http://localhost:8000/products
- About: http://localhost:8000/about
- Contact: http://localhost:8000/contact


- **Pure PHP** - No external dependencies
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with Grid and Flexbox
- **Responsive Design** - Works on all devices
- **No JavaScript Required** - Core functionality works without JS
- **Professional Design** - Modern color scheme and typography


- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile browsers


The form includes these fields:
- Name (required)
- Email (required)
- Phone (optional)
- Subject (required)
- Company (optional)
- Service type (dropdown)
- Message (required)
- Terms agreement (required)

**Note**: Currently this is a static form. To process submissions, you'll need to:
1. Add backend PHP code to handle form submission
2. Set up email sending
3. Validate and sanitize inputs
4. Store submissions in a database (optional)


- **Desktop**: 1200px and above
- **Tablet**: 768px to 1199px
- **Mobile**: Below 768px
- **Small Mobile**: Below 480px

The layout automatically adjusts based on screen size.


1. **Images**: Compress images before uploading
2. **Caching**: Use browser caching headers
3. **Minification**: Minify CSS/JS for production
4. **Compression**: Enable gzip on web server


Edit `resources/views/layouts/app.blade.php`, update the logo link.

Edit `resources/css/app.css`, modify the color values (search for #0066cc).

Edit `resources/views/contact.blade.php`, update:
- Email address
- Phone number
- Address
- Business hours
- Social media links

In `resources/views/about.blade.php`, duplicate a team member card and update:
- Name
- Role
- Description
- Avatar emoji


| Issue | Solution |
|-------|----------|
| Pages not loading | Ensure PHP server is running |
| 404 errors | Check route is defined in `index.php` |
| Styling not showing | Clear browser cache, check CSS path |
| Navigation not working | Verify page files exist in `resources/views/` |


1. ✅ Review all 4 pages
2. ✅ Test all navigation links
3. ✅ Test responsive design (resize browser)
4. ✅ Update content with real information
5. ✅ Add backend form processing if needed
6. ✅ Deploy to production hosting
7. ✅ Set up domain name
8. ✅ Configure email notifications


- PHP Documentation: https://www.php.net/docs.php
- CSS Grid Guide: https://css-tricks.com/snippets/css/complete-guide-grid/
- Flexbox Guide: https://css-tricks.com/snippets/css/a-guide-to-flexbox/
- Responsive Design: https://web.dev/responsive-web-design-basics/


This project fulfills the assignment requirements:
- ✅ Landing Page / Homepage
- ✅ Products and Services page
- ✅ About Us page
- ✅ Contact Us page
- ✅ Built with HTML5, CSS3, and PHP
- ✅ Responsive design
- ✅ Professional styling
- ✅ Ready for GitHub submission

---

**Ready to deploy to GitHub!** All files are in the `website` folder.

