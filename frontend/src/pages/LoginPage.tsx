import { useState } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import type { User } from "../App";
import { API_BASE_URL } from "../config";

type LoginPageProps = {
  onLogin: (user: User) => void;
};

function LoginPage({ onLogin }: LoginPageProps) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [message, setMessage] = useState("");
  const location = useLocation();
  const navigate = useNavigate();

  const registrationSuccess = location.state?.registrationSuccess === true;

  const handleLogin = async () => {
    try {
      const response = await fetch(`${API_BASE_URL}/api/login.php`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        credentials: "same-origin",
        body: JSON.stringify({ email, password }),
      });

      const data = await response.json();

      if (response.ok && data.user) {
        onLogin(data.user);
        navigate("/");
        return;
      }

      setMessage(data.message);
    } catch {
      setMessage("Login failed. Please try again.");
    }
  };

  return (
    <div style={{ padding: "20px" }}>
      <h2>Login</h2>

      {registrationSuccess && (
        <p role="status" style={{ color: "green" }}>
          Your account has been created successfully. Please log in.
        </p>
      )}

      <input
        type="email"
        placeholder="Email"
        value={email}
        onChange={(e) => setEmail(e.target.value)}
      />

      <br /><br />

      <input
        type="password"
        placeholder="Password"
        value={password}
        onChange={(e) => setPassword(e.target.value)}
      />

      <br /><br />

      <button onClick={handleLogin}>Login</button>

      <p>
        <Link to="/forgot-password">Forgot Password?</Link>
      </p>

      <p>{message}</p>
    </div>
  );
}

export default LoginPage;
