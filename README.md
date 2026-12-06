# Eneba Marketplace

A digital game marketplace built as an internship project. Users can browse games, compare seller offers, add products to a cart, complete purchases and view their order history.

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
- Browse available games
- View products and seller offers
- Compare prices between sellers
- Shopping cart
- Checkout and order creation
- Generated digital keys for purchased games
- Order history and purchase details

*Note: Digital keys are currently generated for demonstration purposes.*

## Project Structure

```text
EnebaMarketplace/
│
├── backend/
│   ├── config/
│   │   ├── cors.php
│   │   └── database.php
│   │
│   └── public/
│       └── api/
│
├── frontend/
│   ├── src/
│   ├── public/
│   ├── package.json
│   └── .env.local
│
├── .gitignore
├── README.md
├── AI-Usage-Log.md
└── EnebaMarketplace.code-workspace
```

## Local Development

### 1. Clone the repository

```bash
git clone https://github.com/konkas316/EnebaMarketplace.git
```

### 2. Start the frontend

```bash
cd EnebaMarketplace/frontend
npm install
```

Create a `.env.local` file in the frontend directory:

```env
VITE_API_BASE_URL=https://enebamarketplace.onrender.com
```

Start the development server:

```bash
npm run dev
```

The frontend will be available at:

http://localhost:5173

### 3. Backend Configuration

The backend uses PHP and PostgreSQL.

Its database connection is configured through environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

The frontend URL is configured through:

- `FRONTEND_URL`

Never commit database passwords or other sensitive credentials to GitHub.

## Deployment

The project uses automatic deployment from the GitHub `main` branch.

- Frontend: Vercel
- Backend: Render
- Database: Neon PostgreSQL

## Source Code

GitHub repository:

https://github.com/konkas316/EnebaMarketplace

## Developer

Personal internship project developed to practise frontend development, backend programming, REST APIs, database integration and deployment.
