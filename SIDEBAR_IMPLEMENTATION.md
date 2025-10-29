# Two-Sidebar Implementation

This implementation provides two different sidebars for your Laravel application:

## 1. Main Dashboard Sidebar

- **File**: `resources/views/layouts/sections/menu/verticalMenu.blade.php`
- **Used for**: Main dashboard and general application pages
- **Features**:
  - Corporate Information section
  - Task Engagement with year-based categories
  - Basic settings links
  - Collapsible functionality

## 2. Settings Page Sidebar

- **File**: `resources/views/layouts/sections/menu/verticalSetting.blade.php`
- **Used for**: Settings page only
- **Features**:
  - Back to Dashboard navigation
  - Organized settings categories:
    - General Settings (System Configuration, User Preferences, Notifications)
    - Company Settings (Company Information, Auto Reminders, Comment Settings)
    - Report Settings (Report Templates, Branding & Logo, Print Settings)
    - Security Settings (Access Control, Password Policy, Audit Logs)
  - Interactive menu items with hover effects
  - Collapsible functionality

## How It Works

### Layout Selection

The system automatically selects the appropriate sidebar based on the current route:

```php
@if (request()->routeIs('setting'))
    @include('layouts/sections/menu/verticalSetting')
@else
    @include('layouts/sections/menu/verticalMenu')
@endif
```

### Settings Page Layout

- **File**: `resources/views/layouts/settingsLayout.blade.php`
- **Usage**: The settings page (`resources/views/client/setting.blade.php`) extends this layout
- **Purpose**: Provides a dedicated layout for settings pages with the settings sidebar

### Route Configuration

- **Settings Route**: `/client/setting` (named `setting`)
- **Dashboard Route**: `/client/dashboard` (named `dashboard`)

## Usage

### For Main Dashboard Pages

Use the standard `contentNavbarLayout`:

```php
@extends('layouts/contentNavbarLayout')
```

### For Settings Pages

Use the settings-specific layout:

```php
@extends('layouts/settingsLayout')
```

## Features

### Sidebar Collapse

Both sidebars support:

- Toggle functionality via navbar button
- State persistence using localStorage
- Smooth animations
- Responsive design

### Menu Interactions

- Hover effects on menu items
- Active state management
- Smooth transitions
- Icon-based navigation

## Customization

### Adding New Menu Items

1. **Main Sidebar**: Edit `verticalMenu.blade.php`
2. **Settings Sidebar**: Edit `verticalSetting.blade.php`

### Adding New Settings Categories

Add new sections in `verticalSetting.blade.php` following the existing pattern:

```html
<div>
  <div class="flex items-end space-x-2 py-2 px-4">
    <div class="w-3 h-[1px] mb-1 bg-gray-400"></div>
    <span class="text-[#0667c8] text-[12px] font-normal">Your Category</span>
  </div>
  <div class="ml-6 space-y-1">
    <!-- Your menu items here -->
  </div>
</div>
```

### Styling

Both sidebars use Tailwind CSS classes and can be customized by modifying the respective blade files.

