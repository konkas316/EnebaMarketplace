import { useEffect, useState } from "react";
import { API_BASE_URL } from "./config";
import { Navigate, Routes, Route, useNavigate } from "react-router-dom";

import Navbar from "./components/Navbar";
import HomePage from "./pages/HomePage";
import StorePage from "./pages/StorePage";
import ProductPage from "./pages/ProductPage";
import CartPage from "./pages/CartPage";
import CheckoutPage from "./pages/CheckoutPage";
import LoginPage from "./pages/LoginPage";
import RegisterPage from "./pages/RegisterPage";
import OrderHistoryPage from "./pages/OrderHistoryPage";
import ForgotPasswordPage from "./pages/ForgotPasswordPage";
import ResetPasswordPage from "./pages/ResetPasswordPage";

export type CartItem = {
  id: string;
  title: string;
  seller: string;
  price: string;
};

export type User = {
  id: number;
  username: string;
  email: string;
};

function App() {
  const navigate = useNavigate();

  const [cartItems, setCartItems] = useState<CartItem[]>([]);
  const [user, setUser] = useState<User | null>(null);
  const [authLoading, setAuthLoading] = useState(true);

  useEffect(() => {
    let isMounted = true;

    async function restoreSession() {
      try {
        const response = await fetch(`${API_BASE_URL}/api/me.php`, {
          credentials: "same-origin",
        });

        if (!response.ok) {
          if (isMounted) setUser(null);
          return;
        }

        const data = await response.json();
        if (isMounted) setUser(data.user ?? null);
      } catch {
        if (isMounted) setUser(null);
      } finally {
        if (isMounted) setAuthLoading(false);
      }
    }

    restoreSession();
    return () => {
      isMounted = false;
    };
  }, []);

  const addToCart = (
    game: string,
    seller = "GameStore",
    price?: string
  ) => {
    const defaultPrices: Record<string, string> = {
      "Cyberpunk 2077": "29.99€",
      "Elden Ring": "39.99€",
      "GTA V": "14.99€",
      "Minecraft": "19.99€",
      "Baldur's Gate 3": "44.99€",
      "Helldivers 2": "34.99€",
    };

    const newItem: CartItem = {
      id: crypto.randomUUID(),
      title: game,
      seller,
      price: price ?? defaultPrices[game] ?? "0.00€",
    };

    setCartItems((previousItems) => {
      const alreadyAdded = previousItems.some(
        (item) => item.title === game
      );

      if (alreadyAdded) {
        return previousItems;
      }

      return [...previousItems, newItem];
    });
  };

  const removeFromCart = (id: string) => {
    setCartItems((previousItems) =>
      previousItems.filter((item) => item.id !== id)
    );
  };

  const clearCart = () => {
    setCartItems([]);
  };

  const handleLogin = (loggedInUser: User) => {
    setUser(loggedInUser);
  };

  const handleLogout = async () => {
    try {
      const response = await fetch(`${API_BASE_URL}/api/logout.php`, {
        method: "POST",
        credentials: "same-origin",
      });

      if (!response.ok) {
        return;
      }

      setUser(null);
      clearCart();
      navigate("/");
    } catch {
      // Keep the current UI session if the server could not confirm logout.
    }
  };

  return (
    <div>
      <Navbar
        cartCount={cartItems.length}
        user={user}
        onLogout={handleLogout}
      />

      <Routes>
        <Route path="/" element={<HomePage />} />

        <Route
          path="/orders"
          element={
            authLoading ? <p>Checking session...</p> :
            user ? <OrderHistoryPage user={user} /> :
            <Navigate to="/login" replace />
          }
        />

        <Route path="/store" element={<StorePage />} />

        <Route
          path="/product/:slug"
          element={<ProductPage addToCart={addToCart} />}
        />

        <Route
          path="/cart"
          element={
            <CartPage
              cartItems={cartItems}
              removeFromCart={removeFromCart}
              clearCart={clearCart}
            />
          }
        />

        <Route
          path="/checkout"
          element={
            authLoading ? <p>Checking session...</p> :
            user ? (
              <CheckoutPage
                cartItems={cartItems}
                clearCart={clearCart}
              />
            ) : (
              <Navigate to="/login" replace />
            )
          }
        />

        <Route
          path="/login"
          element={<LoginPage onLogin={handleLogin} />}
        />

        <Route path="/register" element={<RegisterPage />} />
        <Route path="/forgot-password" element={<ForgotPasswordPage />} />
        <Route path="/reset-password" element={<ResetPasswordPage />} />
      </Routes>
    </div>
  );
}

export default App;
