# Backend Deployment Checklist

## Environment
- Configure production environment variables.
- Set APP_ENV=production.
- Set APP_DEBUG=false.
- Configure database credentials.
- Configure a secure application key.
- Use HTTPS for production access.

## Database
- Verify database connectivity.
- Back up existing production data.
- Run migrations using:

  php artisan migrate --force

## Laravel Optimization

Run the appropriate production optimization commands:

  php artisan config:cache
  php artisan route:cache
  php artisan view:cache

## Storage
- Configure writable storage and cache directories.
- Configure public storage access when required.

## Verification
- Run automated tests before deployment.
- Verify API routes.
- Verify authentication and authorization.
- Verify room, facility, and booking endpoints.
- Check application logs after deployment.

## Security
- Never commit .env files.
- Keep APP_DEBUG disabled in production.
- Protect database credentials and application secrets.
