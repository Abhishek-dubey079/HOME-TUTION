# Multi-City Project Structure

This project has been refactored to support multiple cities with minimal code duplication.

## Project Structure

```
home-tution/
├── common/                          # Shared components
│   ├── config-loader.php           # Auto-detects and loads city config
│   ├── header.php                  # Shared header (uses config values)
│   ├── footer.php                  # Shared footer (uses config values)
│   ├── src/                        # PHPMailer library
│   │   ├── PHPMailer.php
│   │   ├── SMTP.php
│   │   └── Exception.php
│   └── tutor-registration-template.php  # Template (not used directly)
│
├── Mumbai/                         # Mumbai city folder
│   ├── config.php                  # Mumbai-specific configuration
│   └── tutor-registration.php      # Uses common components
│
├── Bangalore/                      # Bangalore city folder
│   ├── config.php                  # Bangalore-specific configuration
│   └── tutor-registration.php      # Uses common components
│
├── Pune/                           # Pune city folder
│   ├── config.php                  # Pune-specific configuration
│   └── tutor-registration.php      # Uses common components
│
├── South-Delhi/                    # South Delhi city folder
│   ├── config.php                  # South Delhi-specific configuration
│   └── tutor-registration.php      # Uses common components
│
├── assets/                         # Shared assets (images, CSS, JS)
├── about/                          # Shared about images
└── [other shared folders]          # Other shared resources
```

## Configuration Files

Each city folder contains a `config.php` file with the following structure:

```php
<?php
return [
    'city_name' => 'Mumbai',
    'brand_name' => 'Home Tuition Mumbai',
    'admin_email' => 'admin@example.com',
    'smtp_email' => 'smtp@example.com',
    'smtp_password' => 'your-app-password',
    'phone_1' => '+91-6200030268',
    'phone_2' => '+91-9852162367',
    'contact_email' => 'info@hometuitionmumbai.com',
    'help_email' => 'help@hometuitionmumbai.com',
    'website_url' => 'www.hometuitionmumbai.com',
    'address' => 'Mumbai Address Here',
    'whatsapp_number' => '916200030268',
];
```

## How It Works

1. **Config Auto-Detection**: The `common/config-loader.php` automatically detects which city folder the script is running from and loads the appropriate `config.php`.

2. **Shared Components**: 
   - `common/header.php` and `common/footer.php` use config values to display city-specific information
   - All paths are relative to the city folder (using `../` to access shared assets)

3. **City-Specific Pages**: Each city folder contains its own pages (like `tutor-registration.php`) that:
   - Load the config using `require_once __DIR__ . '/../common/config-loader.php'`
   - Include shared header/footer from `common/`
   - Use city-specific SMTP credentials from config

## Usage

### Accessing a City Site

- Mumbai: `http://localhost/Mumbai/tutor-registration.php`
- Bangalore: `http://localhost/Bangalore/tutor-registration.php`
- Pune: `http://localhost/Pune/tutor-registration.php`
- South Delhi: `http://localhost/South-Delhi/tutor-registration.php`

### Adding a New City

1. Create a new folder (e.g., `Delhi/`)
2. Copy `config.php` from an existing city and update values
3. Copy `tutor-registration.php` from an existing city
4. The config-loader will automatically detect it

### Updating Shared Components

- Edit `common/header.php` or `common/footer.php` to update all cities at once
- All cities will automatically use the updated components

## Key Features

- ✅ Minimal code duplication
- ✅ City-specific SMTP credentials
- ✅ City-specific branding and contact info
- ✅ Shared assets and components
- ✅ Easy to add new cities
- ✅ UI and layout unchanged

## Notes

- All asset paths use `../` to access shared resources from city folders
- PHPMailer is shared in `common/src/`
- Each city can have different SMTP credentials in its `config.php`
- The config-loader automatically detects the city based on the script's location


