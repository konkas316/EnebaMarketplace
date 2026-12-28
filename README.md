# Eneba Marketplace

A digital game marketplace built as an internship project. Users can browse games, compare seller offers, add products to a cart, complete the checkout flow and view their order history.

## Live Website

https://eneba-marketplace-six.vercel.app

## Technologies

### Frontend
- React
- TypeScript
- Vite

### Backend
- PHP
- REST API
- PDO

### Database
- PostgreSQL
- Neon

### Hosting and Deployment
- GitHub — source code and version control
- Vercel — frontend hosting
- Render — backend hosting
- Neon — database hosting

## Architecture

The application consists of three main parts:

1. **Frontend:** React application hosted on Vercel.
2. **Backend:** PHP REST API hosted on Render.
3. **Database:** PostgreSQL database hosted on Neon.

The frontend communicates with the backend through HTTP requests. The backend handles application logic and communicates with the PostgreSQL database.

## Main Features

- User registration and login
- Password reset by email using secure, time-limited reset tokens
- Browse available games
- View products and seller offers
- Compare prices between sellers
- Shopping cart
- Checkout and order creation
- Generated digital keys for purchased games
- Order history and purchase details

**Project limitations:** No external payment provider is integrated. Checkout and order creation are part of the project demonstration. Digital keys are generated for demonstration purposes and are not real game keys.

## Project Structure

```text
EnebaMarketplace/
├── backend/
│   ├── config/
│   │   ├── cors.php
│   │   ├── database.php
│   │   ├── env.php
│   │   └── brevo.php
│   └── public/
│       └── api/
│           ├── request-password-reset.php
│           └── reset-password.php
├── frontend/
│   ├── src/
│   │   ├── pages/
│   │   │   ├── ForgotPasswordPage.tsx
│   │   │   └── ResetPasswordPage.tsx
│   │   ├── public/
│   │   └── App.tsx
│   ├── package.json
│   └── .env.local
├── .gitignore
├── README.md
├── AI-Usage-Log.md
└── EnebaMarketplace.code-workspace
```

*The structure above highlights the main application and password-reset files; other API endpoints and frontend components are omitted for readability.*

## Local Development

### 1. Clone the repository

```bash
git clone https://github.com/konkas316/EnebaMarketplace.git
cd EnebaMarketplace
```

### 2. Start the frontend

```bash
cd frontend
npm install
```

The frontend calls the API through `/api`. Vite proxies these requests to the Render backend during development. If your backend URL differs, create a `.env.local` file in the frontend directory:

```env
API_PROXY_TARGET=https://your-backend.onrender.com
```

Start the development server:

```bash
npm run dev
```

The frontend will be available at:

http://localhost:5173

### 3. Backend Configuration

The backend uses PHP and PostgreSQL. Its database connection is configured through environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

The frontend URL is configured through:

- `FRONTEND_URL`

Email delivery for password reset is configured through Brevo environment variables:

- `BREVO_API_KEY`
- `BREVO_SENDER_EMAIL`
- `BREVO_SENDER_NAME`

Configure these values in the backend hosting environment. Never commit database passwords, API keys, or other sensitive credentials to GitHub.

## Deployment

The project uses automatic deployment from the GitHub `main` branch.

- Frontend: Vercel
- Backend: Render
- Database: Neon PostgreSQL
- Password reset emails: Brevo

Vercel routes `/api/*` requests to the Render backend. This keeps browser API calls on the frontend's origin, allowing the backend to use an HttpOnly, SameSite session cookie without relying on third-party cookies. Set `FRONTEND_URL` in Render to the exact production Vercel origin.

## Source Code

GitHub repository:

https://github.com/konkas316/EnebaMarketplace

## Developer

Personal internship project developed to practise frontend development, backend programming, REST APIs, database integration and deployment.
