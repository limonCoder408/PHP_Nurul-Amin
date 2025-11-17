# CMS Database Schema Documentation

This document describes the database schema for the Tashafe CMS system based on the Figma design.

## Database Tables Overview

### 1. `media` Table
Stores all media files (images, videos, icons) used throughout the site.

**Fields:**
- `id` - Primary key
- `name` - Display name for the media
- `file_name` - Original file name
- `file_path` - Storage path
- `mime_type` - File MIME type
- `file_size` - File size in bytes
- `type` - Media type (image, video, icon, etc.)
- `alt_text` - Alt text for accessibility
- `description` - Media description
- `collection` - Collection grouping (hero, about, gallery, etc.)
- `order` - Display order
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### 2. `pages` Table
Main pages of the website.

**Fields:**
- `id` - Primary key
- `slug` - URL-friendly identifier (unique)
- `title` - Page title
- `meta_description` - SEO meta description
- `meta_keywords` - SEO keywords
- `is_active` - Active status
- `order` - Display order
- `created_at`, `updated_at` - Timestamps

### 3. `page_sections` Table
Sections within pages (Hero, About Us, Our Story, Why Online, Welcome, Values).

**Fields:**
- `id` - Primary key
- `page_id` - Foreign key to `pages`
- `type` - Section type (hero, about_us, our_story, why_online, welcome, values)
- `title` - Section title
- `subtitle` - Section subtitle
- `description` - Section description
- `content` - JSON or long text for complex content
- `background_image_id` - Foreign key to `media` (nullable)
- `icon` - Icon identifier (star, moon, sunburst, etc.)
- `button_text` - Button label
- `button_link` - Button URL
- `button_style` - Button style (primary, secondary, etc.)
- `order` - Display order
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### 4. `content_blocks` Table
Reusable content blocks within page sections.

**Fields:**
- `id` - Primary key
- `page_section_id` - Foreign key to `page_sections`
- `type` - Block type (text, image, video, button, icon, paragraph, etc.)
- `title` - Block title
- `content` - Block content
- `media_id` - Foreign key to `media` (nullable)
- `icon` - Icon identifier
- `additional_data` - JSON for extra fields
- `order` - Display order
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### 5. `mental_health_challenges` Table
Mental health challenge icons displayed in the hero section (Depression, Anxiety, Overwhelm, Stress, Hopelessness, Fear).

**Fields:**
- `id` - Primary key
- `name` - Challenge name
- `slug` - URL-friendly identifier (unique)
- `description` - Challenge description
- `icon` - Icon identifier or path
- `icon_image_id` - Foreign key to `media` (nullable)
- `order` - Display order
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### 6. `therapy_values` Table
The 10 therapy values (Instillation of Hope, Universality, Imparting Information, Altruism, etc.).

**Fields:**
- `id` - Primary key
- `title` - Value title
- `slug` - URL-friendly identifier (unique)
- `description` - Value description
- `icon` - Icon identifier or path
- `icon_image_id` - Foreign key to `media` (nullable)
- `category` - Optional category grouping
- `order` - Display order
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

### 7. `navigation_items` Table
Navigation menu items (Home, Group Therapy, Tashafi Academy, About Us, More).

**Fields:**
- `id` - Primary key
- `label` - Menu item label
- `url` - Menu item URL
- `type` - Item type (link, dropdown, external)
- `parent_id` - Foreign key to `navigation_items` for nested menus (nullable)
- `icon` - Icon identifier
- `order` - Display order
- `is_active` - Active status
- `is_external` - External link flag
- `created_at`, `updated_at` - Timestamps

### 8. `site_settings` Table
General site settings (location, promotional text, social media links, etc.).

**Fields:**
- `id` - Primary key
- `key` - Setting key (unique)
- `value` - Setting value
- `type` - Value type (text, image, url, json, etc.)
- `group` - Setting group (general, header, footer, social, etc.)
- `description` - Setting description
- `created_at`, `updated_at` - Timestamps

**Example Settings:**
- `header.location` - "Riyadh, Saudi Arabia"
- `header.promotional_text` - "Enjoy up to 50% off on your first trip!"
- `social.facebook` - Facebook URL
- `social.instagram` - Instagram URL
- `social.twitter` - Twitter/X URL
- `social.youtube` - YouTube URL

### 9. `page_section_mental_health_challenges` Table (Pivot)
Many-to-many relationship between page sections and mental health challenges.

**Fields:**
- `id` - Primary key
- `page_section_id` - Foreign key to `page_sections`
- `mental_health_challenge_id` - Foreign key to `mental_health_challenges`
- `order` - Display order
- `created_at`, `updated_at` - Timestamps
- Unique constraint on (`page_section_id`, `mental_health_challenge_id`)

### 10. `page_section_therapy_values` Table (Pivot)
Many-to-many relationship between page sections and therapy values.

**Fields:**
- `id` - Primary key
- `page_section_id` - Foreign key to `page_sections`
- `therapy_value_id` - Foreign key to `therapy_values`
- `order` - Display order
- `created_at`, `updated_at` - Timestamps
- Unique constraint on (`page_section_id`, `therapy_value_id`)

### 11. `page_section_media` Table (Pivot)
Many-to-many relationship between page sections and media (for image collages).

**Fields:**
- `id` - Primary key
- `page_section_id` - Foreign key to `page_sections`
- `media_id` - Foreign key to `media`
- `position` - Position identifier (top_left, top_right, bottom_left, etc.)
- `order` - Display order
- `created_at`, `updated_at` - Timestamps
- Unique constraint on (`page_section_id`, `media_id`, `position`)

## Relationships

1. **Pages → Page Sections**: One-to-Many
2. **Page Sections → Content Blocks**: One-to-Many
3. **Page Sections → Mental Health Challenges**: Many-to-Many (via pivot table)
4. **Page Sections → Therapy Values**: Many-to-Many (via pivot table)
5. **Page Sections → Media**: Many-to-Many (via pivot table) + One-to-One (background_image)
6. **Content Blocks → Media**: Many-to-One
7. **Mental Health Challenges → Media**: Many-to-One (icon_image)
8. **Therapy Values → Media**: Many-to-One (icon_image)
9. **Navigation Items → Navigation Items**: Self-referential (parent-child)

## Usage Examples

### Hero Section
- Create a `page_section` with `type = 'hero'`
- Link 6 `mental_health_challenges` via pivot table
- Set `background_image_id` to hero background image
- Add content blocks for title, subtitle, and button

### About Us Section
- Create a `page_section` with `type = 'about_us'`
- Link multiple media items via `page_section_media` pivot table for image collage
- Add content blocks for text content

### Therapy Values Section
- Create a `page_section` with `type = 'values'`
- Link 10 `therapy_values` via pivot table
- Each therapy value has its own icon and description

## Migration Order

The migrations should run in this order:
1. `create_media_table` (must be first - referenced by other tables)
2. `create_pages_table`
3. `create_mental_health_challenges_table`
4. `create_therapy_values_table`
5. `create_navigation_items_table`
6. `create_site_settings_table`
7. `create_page_sections_table` (references pages and media)
8. `create_content_blocks_table` (references page_sections and media)
9. `create_page_section_mental_health_challenges_table` (pivot)
10. `create_page_section_therapy_values_table` (pivot)
11. `create_page_section_media_table` (pivot)

