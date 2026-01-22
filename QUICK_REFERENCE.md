# Quick Reference - Professional UI System

## 🎨 Color Palette Quick Reference

### Use Primary (Indigo) For:
- Main CTA buttons
- Active navigation items
- Primary forms
- Important badges

### Use Accent (Cyan) For:
- Secondary buttons
- Highlights
- Active loan status
- Special features

### Use Success (Emerald) For:
- Completed transactions
- Approval badges
- Success messages
- Growth indicators

### Use Warning (Amber) For:
- Pending actions
- Outstanding amounts
- Caution messages
- Warning badges

### Use Danger (Red) For:
- Error messages
- Delete buttons
- Defaulted loans
- Critical alerts

---

## 🧩 Component Quick Start

### Button Component
```blade
<!-- Primary Button -->
<x-button variant="primary" size="md">
    <i data-feather="plus" class="w-4 h-4"></i>
    Add Item
</x-button>

<!-- Outline Button -->
<x-button variant="outline" href="/path">Edit</x-button>

<!-- Danger Button -->
<x-button variant="danger" type="submit">Delete</x-button>
```

### Card Component
```blade
<x-card title="Card Title" subtitle="Optional subtitle" bordered>
    <p>Card content goes here</p>
</x-card>
```

### Stat Card Component
```blade
<x-stat-card 
    title="Members" 
    value="1,250" 
    change="+12%" 
    changeType="positive"
    color="primary"
/>
```

### Form Group Component
```blade
<x-form-group label="Name" required error="{{ $errors->first('name') }}">
    <x-input type="text" name="name" placeholder="Enter name" />
</x-form-group>
```

### Badge Component
```blade
<x-badge variant="success">Active</x-badge>
<x-badge variant="danger">Overdue</x-badge>
<x-badge variant="warning">Pending</x-badge>
```

### Table Component
```blade
<x-table>
    <x-slot name="head">
        <x-table-head sortable sort="name">Name</x-table-head>
        <x-table-head>Email</x-table-head>
    </x-slot>
    @foreach($items as $item)
    <tr>
        <x-table-cell>{{ $item->name }}</x-table-cell>
        <x-table-cell>{{ $item->email }}</x-table-cell>
    </tr>
    @endforeach
</x-table>
```

---

## 📐 Responsive Breakpoints

```
sm: 640px  (tablets)
md: 768px  (small laptops)
lg: 1024px (desktops)
xl: 1280px (large desktops)
2xl: 1536px (extra large)
```

### Usage:
```blade
<!-- Hidden on mobile, visible on medium screens and up -->
<div class="hidden md:block">Content</div>

<!-- Grid responsive -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
```

---

## 📝 Form Validation Example

```blade
@if ($errors->has('email'))
    <x-form-group label="Email" error="{{ $errors->first('email') }}">
        <x-input type="email" name="email" :error="true" />
    </x-form-group>
@else
    <x-form-group label="Email">
        <x-input type="email" name="email" />
    </x-form-group>
@endif
```

---

## 🎯 Layout Template Structure

### For Authenticated Pages:
```blade
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-bold text-secondary-900">Page Title</h1>
    </x-slot>

    <x-slot name="actions">
        <x-button href="/path">Action</x-button>
    </x-slot>

    <!-- Page content -->
    <x-card title="Card">
        Content
    </x-card>
</x-app-layout>
```

---

## 🔤 Typography Scale

```
text-xs:   0.75rem  (12px)   - Small labels
text-sm:   0.875rem (14px)   - Small text
text-base: 1rem     (16px)   - Body text
text-lg:   1.125rem (18px)   - Large text
text-xl:   1.25rem  (20px)   - Extra large
text-2xl:  1.5rem   (24px)   - Headings
text-3xl:  1.875rem (30px)   - Section heads
text-4xl:  2.25rem  (36px)   - Major headings
text-5xl:  3rem     (48px)   - Page titles
text-6xl:  3.75rem  (60px)   - Hero titles
```

---

## 💬 Toast Notifications

```blade
<!-- In template for flash session -->
@if(session('success'))
    <script>
        window.dispatchEvent(new CustomEvent('show-toast', { 
            detail: { message: '{{ session('success') }}', type: 'success' } 
        }));
    </script>
@endif

<!-- From JavaScript -->
window.dispatchEvent(new CustomEvent('show-toast', { 
    detail: { 
        message: 'Operation successful!', 
        type: 'success'  // success, error, warning, info
    } 
}));
```

---

## 🎨 Spacing Scale

```
0    = 0px
1    = 4px
2    = 8px
3    = 12px
4    = 16px
6    = 24px
8    = 32px
12   = 48px
16   = 64px
20   = 80px
24   = 96px
```

### Usage:
```blade
<!-- Padding -->
<div class="p-6">       <!-- 24px padding all sides -->
<div class="px-4 py-6"> <!-- horizontal and vertical -->

<!-- Margin -->
<div class="mb-4">      <!-- margin bottom 16px -->
<div class="mt-8">      <!-- margin top 32px -->

<!-- Gap (in grids) -->
<div class="gap-6">     <!-- 24px gap between items -->
```

---

## 🖼️ Shadow Options

```
shadow-sm:    Light shadow for subtle elevation
shadow-md:    Medium shadow for cards
shadow-lg:    Large shadow for important elements
shadow-xl:    Extra large shadow for modals
shadow-card:  Special card shadow (0 4px 12px)
shadow-glow:  Glowing effect (primary color)
```

---

## ✨ Interactive States

### Hover Effects
```blade
<!-- Cards with hover -->
<x-card hover>Content</x-card>

<!-- Links with hover color change -->
<a class="text-primary-600 hover:text-primary-700">Link</a>

<!-- Buttons with hover scale -->
<a class="hover:scale-105 transition-all">Clickable</a>
```

### Transitions
```blade
<!-- Smooth transitions -->
<div class="transition-all duration-200">
    Content
</div>

<!-- Specific property -->
<div class="transition-colors duration-200">
    Content
</div>
```

---

## 🔒 Common Patterns

### Success/Error Display
```blade
@if ($errors->any())
    <div class="bg-danger-50 border border-danger-200 rounded-lg p-4 mb-4">
        <h3 class="text-danger-900 font-semibold mb-2">Errors occurred:</h3>
        <ul class="text-danger-700 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### Empty State
```blade
@forelse ($items as $item)
    <div>{{ $item->name }}</div>
@empty
    <div class="text-center py-12">
        <i data-feather="inbox" class="w-12 h-12 text-secondary-300 mx-auto"></i>
        <p class="text-secondary-500 mt-2">No items found</p>
    </div>
@endforelse
```

### Loading State
```blade
<button class="inline-flex items-center gap-2 px-4 py-2">
    <div class="animate-spin">
        <i data-feather="loader" class="w-4 h-4"></i>
    </div>
    Processing...
</button>
```

---

## 📱 Mobile First Example

```blade
<!-- Stack on mobile, flex on larger screens -->
<div class="flex flex-col md:flex-row gap-4">
    <div class="w-full md:w-1/2">Column 1</div>
    <div class="w-full md:w-1/2">Column 2</div>
</div>

<!-- Grid that adapts -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Cards will stack on mobile, 2 cols on tablet, 4 cols on desktop -->
</div>
```

---

## 🎯 Icon Usage

```blade
<!-- Add icon with size -->
<i data-feather="plus" class="w-4 h-4"></i>       <!-- 16px -->
<i data-feather="plus" class="w-5 h-5"></i>       <!-- 20px -->
<i data-feather="plus" class="w-6 h-6"></i>       <!-- 24px -->

<!-- Icon with color -->
<i data-feather="check" class="w-5 h-5 text-success-600"></i>

<!-- Initialize after content loads -->
<script>
    feather.replace();
</script>
```

---

## 🚀 Performance Tips

1. **Lazy Load Images**: Use native `loading="lazy"`
2. **Minimize JS**: Use Alpine.js instead of jQuery
3. **CSS Purging**: Tailwind removes unused CSS automatically
4. **Icons**: Feather Icons are lightweight SVGs
5. **Charts**: Load Chart.js only on needed pages

---

## 🔗 File Locations

### Components
- `resources/views/components/button.blade.php`
- `resources/views/components/card.blade.php`
- `resources/views/components/stat-card.blade.php`
- `resources/views/components/form-group.blade.php`
- `resources/views/components/input.blade.php`
- `resources/views/components/textarea.blade.php`
- `resources/views/components/table.blade.php`
- `resources/views/components/badge.blade.php`
- `resources/views/components/toast.blade.php`

### Layouts
- `resources/views/layouts/app.blade.php` (main layout)
- `resources/views/layouts/sidebar.blade.php` (navigation)

### Pages
- `resources/views/dashboard.blade.php`
- `resources/views/welcome.blade.php`
- `resources/views/members/` (members pages)
- `resources/views/loans/` (loans pages)
- `resources/views/repayments/` (repayment pages)
- `resources/views/reports/` (report pages)

---

## 📚 Tailwind Classes Cheat Sheet

```
Display:     block, inline-block, inline-flex, flex, grid, hidden
Width:       w-full, w-1/2, w-1/3, w-1/4, w-screen
Max Width:   max-w-sm, max-w-md, max-w-lg, max-w-4xl
Height:      h-full, h-screen, h-96, h-80
Padding:     p-4, px-4, py-4, pb-4
Margin:      m-4, mx-4, my-4, -mb-1
Colors:      bg-primary-600, text-secondary-900, border-danger-300
Rounded:     rounded, rounded-lg, rounded-full
Shadows:     shadow, shadow-lg, shadow-2xl
Flex:        flex-col, flex-row, justify-center, items-center, gap-4
Grid:        grid-cols-1, grid-cols-4, gap-6
Transitions: transition, transition-all, duration-200, ease-in-out
```

---

**Last Updated**: January 13, 2026  
**Version**: 1.0  
**Status**: Ready for Production
