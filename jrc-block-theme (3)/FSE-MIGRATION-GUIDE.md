# JRC Block Theme - Full Site Editing Migration Guide

## Overview

This is a modern **Full Site Editing (FSE)** WordPress theme that transforms your JRC website into a fully visual, drag-and-drop editing experience. No more hardcoded content!

## What's Changed?

### ✅ Before (Classic Theme)
- Hardcoded HTML in PHP files
- Required code editing for changes
- Limited Customizer options
- Separate templates for each page type

### ✨ After (Block Theme)
- Visual editing with blocks
- Drag and drop interface
- Global Styles panel for design
- Reusable patterns and template parts

---

## Installation

### Step 1: Backup Your Current Site
**Important:** Always backup before switching themes!

1. Use a plugin like **UpdraftPlus** or **Duplicator**
2. Export your content: Tools → Export
3. Save your media library

### Step 2: Install the Block Theme

1. Download `jrc-block-theme.zip`
2. WordPress Admin → Appearance → Themes
3. Click **Add New** → **Upload Theme**
4. Choose the zip file and click **Install Now**
5. Click **Activate**

### Step 3: Set Up Site Editor

1. Go to **Appearance → Editor**
2. You'll see the new Site Editor interface
3. Click **Styles** to customize global design

---

## Using the Site Editor

### Accessing the Site Editor

**Appearance → Editor**

The Site Editor has three main sections:

1. **Templates** - Page layouts (home, single post, etc.)
2. **Template Parts** - Reusable sections (header, footer)
3. **Styles** - Global design settings

---

## Global Styles - Your Design Control Center

### Accessing Global Styles

1. Appearance → Editor → **Styles** (top right)
2. Or click any template → **Styles** button

### What You Can Edit

#### 1. **Colors**
**Location:** Styles → Colors

**Pre-configured Palette:**
- **Sky Blue** (#7DCFEC) - Primary actions
- **Navy Blue** (#002B5B) - Headers, text
- **Gold** (#FFD700) - Highlights, accents
- **Crimson Red** (#E31E3C) - Secondary actions
- Gray shades for backgrounds

**How to Use:**
- Click any color to change it site-wide
- Add new colors with the + button
- Colors automatically update everywhere they're used

#### 2. **Typography**
**Location:** Styles → Typography

**Font Families:**
- **Inter** - Body text, paragraphs
- **Outfit** - Headings, titles

**Font Sizes:**
- Small (0.875rem)
- Medium (1rem)
- Large (1.125rem)
- Extra Large (1.5rem)
- 2X Large (2rem)
- 3X Large (2.5rem)
- Huge (3rem)

**How to Edit:**
- Click "Text" to change body font
- Click heading levels (H1-H6) individually
- Adjust line height, letter spacing

#### 3. **Layout**
**Location:** Styles → Layout

**Settings:**
- **Content Width:** 800px (text columns)
- **Wide Width:** 1200px (full-width sections)

**Spacing:**
- XS (0.5rem) to 3XL (6rem)
- Used for padding and margins

#### 4. **Elements**
**Location:** Styles → Elements

Customize:
- **Links** - Color, hover effects
- **Buttons** - Background, text, padding
- **Headings** - Font, size, weight

---

## Editing the Header

### Location
**Appearance → Editor → Template Parts → Header**

### Editable Elements

1. **Top Bar:**
   - Phone number and email (text blocks)
   - Top navigation menu
   - Background color

2. **Main Header:**
   - Logo (click to upload new image)
   - Logo text (JAMAICA RACING / COMMISSION)
   - Main navigation menu

### How to Edit

#### Change Contact Info:
1. Click the phone number text
2. Type new number
3. Click email and update

#### Edit Logo:
1. Click logo image block
2. Click "Replace" in block toolbar
3. Upload new logo (300x100px recommended)

#### Update Logo Text:
1. Click "JAMAICA RACING" text
2. Type new text
3. Same for "COMMISSION" subtext

#### Modify Navigation:
1. Click navigation block
2. Click "Edit" → Opens Navigation editor
3. Add/remove/reorder menu items
4. Drag items to create dropdowns

**Pro Tip:** Navigation menus are managed in **Appearance → Navigation** (still accessible like before)

---

## Editing the Footer

### Location
**Appearance → Editor → Template Parts → Footer**

### Editable Sections

1. **Brand Column** (Left)
   - Footer logo
   - "JRC" heading
   - Description text
   - Social media links

2. **Contact Column**
   - Address
   - Phone numbers
   - WhatsApp link
   - Email

3. **Quick Links** (Navigation)
4. **Information Links**

### How to Edit

#### Update Contact Info:
1. Click any text element
2. Type new information
3. Links update automatically

#### Change Social Links:
1. Click social icons block
2. Add/remove services
3. Click each icon to update URL

#### Modify Footer Menus:
1. Click navigation block
2. Edit in place or use Navigation editor

---

## Using Block Patterns

### What Are Patterns?

Pre-designed sections you can insert anywhere with one click!

### Available Patterns

#### 1. **Hero Section**
Full-width banner with:
- Badge (EST. 1972)
- Large heading with highlight
- Description text
- Call-to-action button
- Circular image

**How to Use:**
1. Edit any page/template
2. Click + to add block
3. Choose "Patterns" tab
4. Search "Hero Section"
5. Click to insert

**Editing:**
- Click badge to change text
- Click heading - type new text
- Highlight "Fairness & Transparency" to change color
- Click image to replace
- Button text and link fully editable

#### 2. **Services Section**
Grid of service cards with:
- Icons/images
- Titles
- Descriptions
- CTA buttons

**How to Customize:**
1. Insert pattern
2. Click any card
3. Edit title, description, button
4. Replace image if needed
5. Add/remove cards by duplicating columns

#### 3. **News Section**
Latest posts display with:
- Featured images
- Post titles
- Excerpts
- Read more links

**Auto-Updates:** This uses a Query Loop block, so it automatically shows your latest posts!

**Customization:**
1. Click query block
2. Settings → Change post count
3. Modify layout (grid/list)
4. Adjust spacing

#### 4. **Team Members**
Team grid with:
- Circular photos
- Names
- Positions
- Bios
- Email links

**Adding Team Members:**
1. Insert pattern
2. Duplicate columns for more members
3. Update photos, names, details
4. Remove unneeded columns

---

## Creating Pages

### Using the Page Editor

1. **Pages → Add New**
2. You'll see the block editor
3. Click + to add blocks
4. Insert patterns for quick layouts

### Building a Page Step-by-Step

#### Example: About Us Page

1. Create new page: **Pages → Add New**
2. Title: "About Us"
3. Click + → Search "Hero Section"
4. Edit hero content
5. Click + below → Add paragraph block
6. Write content
7. Click + → Search "Team Members"
8. Customize team section
9. Click **Publish**

### Page Templates

Your pages automatically use the **page.html** template, which includes:
- Header (automatic)
- Content area (your blocks)
- Footer (automatic)

---

## Editing Templates

### What Are Templates?

Templates control the layout of different page types:
- **home.html** - Homepage
- **single.html** - Blog posts
- **page.html** - Regular pages
- **index.html** - Archive pages

### How to Edit Templates

1. **Appearance → Editor**
2. Click **Templates**
3. Choose template to edit
4. Make changes
5. Click **Save**

### Template Structure

#### Homepage (home.html)
Contains three patterns:
- Hero Section
- Services Section
- News Section

**To Add More:**
1. Edit home template
2. Click + between sections
3. Insert new pattern
4. Save

#### Blog Post (single.html)
Shows:
- Post title
- Date, author, categories
- Featured image
- Post content
- Tags
- Comments

**Customization:**
- Rearrange elements by dragging
- Hide/show elements (click block → settings)
- Change typography, colors

---

## Working with Navigation Menus

### Creating Menus

**Still in the same place!**

1. **Appearance → Navigation**
2. Create new menu or edit existing
3. Add pages, custom links
4. Drag to reorder
5. Indent to create dropdowns
6. Save

### Using Menus in Templates

1. Edit header or any template
2. Insert **Navigation block**
3. Click block → Settings
4. Choose your menu
5. Or click "Start blank" and build inline

---

## Styling Blocks

### Block Settings

Every block has settings:

#### Block Toolbar (Top)
- Alignment
- Bold, italic, link
- Text color
- More options (...)

#### Settings Panel (Right)
- **Block** tab - Block-specific settings
- **Styles** tab - Design options

### Common Customizations

#### Change Block Color:
1. Click block
2. Settings panel → Styles
3. Click color
4. Choose from palette or custom

#### Adjust Spacing:
1. Click block
2. Settings → Styles → Dimensions
3. Set padding/margin
4. Use spacing presets (XS-3XL)

#### Background Color:
1. Select group/section
2. Settings → Styles → Color
3. Set background

---

## Block Styles (Pre-made Designs)

### What Are Block Styles?

One-click style variations for blocks!

### Available Styles

#### Group Block Styles:
- **Card** - White background, shadow
- **Service Card** - Gradient background
- **Team Card** - With hover effect
- **News Card** - Blog post layout
- **Hero** - Full-width gradient
- **Top Bar** - Navy background
- **Footer** - Footer styling

#### How to Apply:
1. Click group block
2. Block toolbar → Click style icon
3. Choose style
4. Block updates instantly

---

## Migration Checklist

### Content to Transfer

- [ ] **Logo** - Upload in header
- [ ] **Contact Info** - Update in header & footer
- [ ] **Services** - Add to Services pattern
- [ ] **Team Members** - Add to Team pattern
- [ ] **Social Links** - Update in footer
- [ ] **About Content** - Create About page
- [ ] **News/Blog Posts** - Should carry over automatically
- [ ] **Navigation Menus** - Verify in Appearance → Navigation

### Design to Match

- [ ] **Colors** - Set in Global Styles → Colors
- [ ] **Fonts** - Already set (Inter & Outfit)
- [ ] **Logo Placement** - Adjust in header
- [ ] **Button Style** - Set in Global Styles → Elements
- [ ] **Spacing** - Adjust in templates

---

## Tips for Success

### Best Practices

1. **Use Patterns** - Don't rebuild from scratch
2. **Edit in Place** - Click and type directly
3. **Test Mobile** - Use preview modes
4. **Save Versions** - Duplicate templates before major changes
5. **Use Groups** - Wrap related blocks for easy styling

### Keyboard Shortcuts

- **/** - Quick block inserter
- **Ctrl/Cmd + Z** - Undo
- **Ctrl/Cmd + Shift + Z** - Redo
- **Ctrl/Cmd + K** - Insert link
- **Ctrl/Cmd + S** - Save

### Common Tasks

#### Change Section Background:
1. Click anywhere in section
2. Press ↑ until you select the Group
3. Settings → Background color

#### Duplicate a Section:
1. Select group/section
2. Click ⋮ → Duplicate
3. Drag to new position

#### Hide on Mobile:
1. Select block
2. Settings → Advanced → Additional CSS
3. Add class: `hide-mobile`

---

## Troubleshooting

### "Patterns Not Showing"

**Solution:**
1. Clear browser cache
2. Go to Settings → Permalinks
3. Click "Save Changes" (flush rewrite rules)

### "Navigation Not Working"

**Solution:**
1. Appearance → Navigation
2. Verify menus exist
3. Edit header → Select navigation block
4. Link to correct menu

### "Styles Not Applying"

**Solution:**
1. Clear browser cache
2. Clear WordPress cache (if using caching plugin)
3. Edit Styles → Typography → Make small change and revert
4. Forces style refresh

### "Images Not Displaying"

**Solution:**
1. Check image uploads in Media Library
2. Verify image URLs in blocks
3. Re-upload if needed

---

## Advanced Customization

### Creating Custom Patterns

1. Build your section with blocks
2. Select all blocks (Ctrl/Cmd + A)
3. Click ⋮ → Create pattern
4. Name and save
5. Reuse anywhere!

### Custom CSS (If Needed)

1. Appearance → Editor → Styles
2. Click ⋮ → Additional CSS
3. Add custom styles

**Example:**
```css
.hide-mobile {
    @media (max-width: 768px) {
        display: none;
    }
}
```

### Creating Template Variations

1. Appearance → Editor → Templates
2. Select template
3. Click ⋮ → Duplicate
4. Rename (e.g., "Page - Sidebar")
5. Edit layout
6. Save

---

## Resources

### WordPress Documentation
- [Block Editor Handbook](https://wordpress.org/support/article/wordpress-editor/)
- [Full Site Editing](https://wordpress.org/support/article/site-editor/)
- [Block Patterns](https://wordpress.org/support/article/block-pattern/)

### Video Tutorials
Search YouTube for:
- "WordPress Full Site Editing Tutorial"
- "Block Theme Customization"
- "Site Editor Guide"

---

## Getting Help

### Support Channels

1. **WordPress Forums** - wordpress.org/support
2. **Block Editor** - Click ? icon in editor
3. **Community** - WordPress Facebook groups

---

## Frequently Asked Questions

### Can I go back to the old theme?

Yes! Just switch themes in Appearance → Themes. Your content is safe.

### Will my content be lost?

No. Posts, pages, and media remain unchanged. Only the presentation changes.

### Do I need to learn code?

Absolutely not! Everything is visual and click-based.

### Can I still use plugins?

Yes! Plugins work the same as before.

### What about SEO?

All SEO plugins (Yoast, Rank Math, etc.) work normally with block themes.

---

## Next Steps

1. ✅ Install the block theme
2. ✅ Set up Global Styles (colors, fonts)
3. ✅ Edit header and footer template parts
4. ✅ Create homepage using patterns
5. ✅ Build other pages
6. ✅ Test on mobile devices
7. ✅ Launch!

**Congratulations!** You now have a modern, fully editable WordPress site powered by Full Site Editing. No more hardcoded HTML - just visual, intuitive editing.
