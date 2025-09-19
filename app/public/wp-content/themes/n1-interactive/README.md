# N1 Interactive Casino Theme

Professional WordPress theme designed for casino and gaming websites.

## Features

### 🎰 Slot Management System
- **Dynamic slot cards** - Automatically generated from WordPress database
- **AJAX add/delete** - Add and remove slots without page reload
- **Image upload** - Support for custom slot images with preview
- **Auto badges** - Automatic assignment of badges (NOUVEAU, POPULAIRE, TOP, EXCLUSIF)

### 🎨 Modern Design
- **Responsive layout** - Optimized for all devices
- **Gradient backgrounds** - Professional blue gradient design
- **Swiper integration** - Smooth carousels for slots and providers
- **Mobile-first approach** - Perfect mobile experience

### ⚡ Technical Features
- **Custom Post Type** - 'slot' post type for easy management
- **AJAX Security** - Nonce verification for all AJAX requests
- **File Upload Support** - Featured images for slots
- **Clean Code** - Well-commented and structured code

## Installation

1. Upload the theme folder to `/wp-content/themes/`
2. Activate the theme through WordPress admin
3. Upload your slot images and logos to `/wp-content/uploads/2025/09/`
4. Start adding slots using the form on the homepage

## File Structure

```
n1-interactive/
├── style.css           # Main stylesheet with theme info
├── functions.php       # WordPress functions and AJAX handlers
├── index.php          # Main template with slot form
├── header.php         # Site header
├── footer.php         # Site footer
├── screenshot.png     # Theme preview image
├── js/
│   └── theme.js       # JavaScript for AJAX and Swiper
└── README.md          # This file
```

## Usage

### Adding Slots
1. Navigate to the homepage
2. Use the "Add New Slot" form
3. Enter slot name and upload image
4. Click "Add Slot"

### Managing Slots
- **Delete**: Click the "×" button on any slot card
- **Edit**: Use WordPress admin panel (Dashboard → Slots)

## Customization

### Colors
Update CSS variables in `style.css`:
```css
:root {
    --primary-gradient: linear-gradient(180deg, #054382 0%, #032858 100%);
    --accent-gold: #FFD700;
    --accent-orange: #FF6B35;
}
```

### Images
Replace default images in `/wp-content/uploads/2025/09/`:
- `logo.png` - Site logo
- `banner.png` - Banner image
- `Lucky Penny.png` - Default slot image
- `bg-pattern-05.webp` - Background pattern

## Browser Support
- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Requirements
- WordPress 5.0+
- PHP 7.4+
- MySQL 5.6+

## License
GPL v2 or later

## Author
N1 Interactive
https://n1-interactive.com