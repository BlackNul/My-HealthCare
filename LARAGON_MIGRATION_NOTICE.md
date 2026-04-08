# Migration from XAMPP to Laragon

This project has been updated to work with Laragon instead of XAMPP. All functionality remains the same, but the setup process has been adjusted for Laragon.

## What's Changed

1. **Server Environment**: Switched from XAMPP to Laragon
2. **Startup Scripts**: Updated batch files to work with Laragon
3. **Documentation**: All guides now reference Laragon instead of XAMPP

## New Files Added

- [start-laragon-phpmyadmin.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/start-laragon-phpmyadmin.bat) - Starts Laragon and opens phpMyAdmin
- [setup-database-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/setup-database-laragon.bat) - Sets up the database using Laragon
- [start-server-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/start-server-laragon.bat) - Starts the PHP built-in server with Laragon
- [deploy-to-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/deploy-to-laragon.bat) - Deploys the application to Laragon's www directory
- [deploy-to-laragon.ps1](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/deploy-to-laragon.ps1) - PowerShell script for deployment

## Updated Files

- [PROJECT_STARTUP_GUIDE.md](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/PROJECT_STARTUP_GUIDE.md) - Updated to reference Laragon
- [BACKEND_FUNCTIONALITY_SUMMARY.md](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/BACKEND_FUNCTIONALITY_SUMMARY.md) - Updated to reference Laragon
- [index.php](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/index.php) - Updated setup instructions

## How to Use with Laragon

1. Install Laragon from https://laragon.org/download/
2. Run [start-laragon-phpmyadmin.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/start-laragon-phpmyadmin.bat) to start Laragon
3. Start Apache and MySQL services in Laragon
4. Create the database using phpMyAdmin
5. Run [setup-database-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/setup-database-laragon.bat) to set up tables
6. Either:
   - Run [start-server-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/start-server-laragon.bat) to use PHP's built-in server
   - Or run [deploy-to-laragon.bat](file:///c%3A/Users/raj20/OneDrive/Desktop/FP/deploy-to-laragon.bat) to deploy to Laragon's www directory

## Benefits of Using Laragon

1. **Faster Performance**: Laragon is generally faster than XAMPP
2. **Easy Virtual Hosts**: Automatic virtual host creation
3. **Modern Interface**: Cleaner, more intuitive interface
4. **Auto Service Management**: Services start automatically
5. **Better PHP Support**: More up-to-date PHP versions

The application functionality remains exactly the same - only the local development environment has changed.