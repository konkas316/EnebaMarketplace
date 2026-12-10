# Eneba Marketplace

A digital game marketplace prototype developed as part of the Eneba Software Engineer Internship assignment.

The application demonstrates a digital marketplace where users can browse games, compare seller offers, manage a shopping cart, complete simulated purchases, and access their digital game keys.

## Live Demo

[Open Eneba Marketplace](https://eneba-marketplace-six.vercel.app)

## Technologies

**Frontend**
- React
- TypeScript
- Vite
- CSS

**Backend**
- PHP
- REST API

**Database**
- PostgreSQL (Neon)

**Deployment**
- Frontend: Vercel
- Backend: Render
- Database: Neon

## Features

- Game catalog with search and filtering
- Platform and region selection
- Product details and multiple seller offers
- Homepage with featured products and deals
- Shopping cart
- User registration and authentication
- Simulated checkout and payment
- Digital game key delivery
- Order history for registered users

## Project Structure

```text
EnebaMarketplace/
├── backend/
│   ├── config/
│   └── public/
│       └── api/
├── frontend/
├── EnebaMarketplace.sql
├── AI-Usage-Log.md
└── README.md
```

## Database Setup

The application uses a PostgreSQL database hosted on Neon.

1. Create a PostgreSQL database in Neon.
2. Configure the following environment variables for the backend:

   - `DB_HOST`
   - `DB_PORT`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASSWORD`

3. The backend connects to PostgreSQL using PDO.

Database credentials and other sensitive configuration should be kept in environment variables and must not be committed to the repository.

## Local Development

### Backend

Navigate to the backend directory:

```bash
cd backend
```

Start the PHP development server:

```bash
php -S localhost:8000 -t public
```

### Frontend

Open another terminal and navigate to the frontend directory:

```bash
cd frontend
```

Install dependencies:

```bash
npm install
```

Start the development server:

```bash
npm run dev
```

The frontend development server will be available at:

`http://localhost:5173`

The frontend uses the `VITE_API_BASE_URL` environment variable to specify the backend API address. For local development, set it to:

```env
VITE_API_BASE_URL=http://localhost:8000
```

## Notes

- Payments are simulated. No real financial transactions are processed.
- The project is intended as a demonstration of a digital game marketplace.
- Database credentials and environment-specific configuration are supplied through environment variables and are not included in the public repository.
