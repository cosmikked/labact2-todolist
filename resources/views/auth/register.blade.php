<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TASKFLOW — Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --navy: #0F2854;
      --blue: #1C4D8D;
      --mid: #4988C4;
      --sky: #BDE8F5;
      --white: #FFFFFF;
      --offwhite: #F4F8FC;
      --border: #DDE8F4;
      --text: #0F2854;
      --muted: #8AAFD0;
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: var(--white);
    }

    .auth-container {
      min-height: 100vh;
      display: flex;
    }

    .auth-left-panel {
      flex: 1;
      background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      color: var(--white);
    }

    .brand-logo {
      width: 64px;
      height: 64px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      margin-bottom: 32px;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .brand-content h2 {
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 32px;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
    }

    .brand-content p {
      font-size: 16px;
      opacity: 0.9;
      line-height: 1.6;
      max-width: 320px;
    }

    .auth-right-panel {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      background: var(--white);
      overflow-y: auto;
    }

    .form-wrapper {
      width: 100%;
      max-width: 420px;
    }

    .form-header {
      margin-bottom: 32px;
      text-align: center;
    }

    .form-header h1 {
      font-family: 'Syne', sans-serif;
      color: var(--navy);
      font-size: 28px;
      font-weight: 800;
      letter-spacing: -0.01em;
      margin-bottom: 8px;
    }

    .form-header p {
      color: var(--muted);
      font-size: 14px;
      line-height: 1.6;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-label {
      display: block;
      color: var(--blue);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 8px;
      font-family: 'Syne', sans-serif;
    }

    .form-input {
      width: 100%;
      padding: 12px 16px;
      background: var(--offwhite);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: var(--navy);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-input:focus {
      border-color: var(--mid);
      box-shadow: 0 0 0 3px rgba(189, 232, 245, 0.3);
    }

    .form-input::placeholder {
      color: var(--muted);
      opacity: 0.7;
    }

    .checkbox-group {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 20px;
    }

    .checkbox-input {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: var(--blue);
      margin-top: 2px;
      flex-shrink: 0;
    }

    .checkbox-label {
      font-size: 13px;
      color: var(--text);
      cursor: pointer;
      user-select: none;
      line-height: 1.4;
    }

    .checkbox-label a {
      color: var(--blue);
      text-decoration: none;
      font-weight: 600;
      transition: opacity 0.15s;
    }

    .checkbox-label a:hover {
      opacity: 0.8;
    }

    .btn {
      width: 100%;
      padding: 12px 22px;
      border: none;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.04em;
      cursor: pointer;
      transition: all 0.15s;
      outline: none;
      text-transform: uppercase;
    }

    .btn-primary {
      background: var(--blue);
      color: var(--white);
      box-shadow: 0 2px 12px rgba(28, 77, 141, 0.25);
    }

    .btn-primary:hover {
      background: var(--navy);
      transform: translateY(-1px);
      box-shadow: 0 4px 16px rgba(28, 77, 141, 0.3);
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .btn-ghost {
      background: transparent;
      color: var(--blue);
      border: 1.5px solid var(--border);
      margin-top: 12px;
    }

    .btn-ghost:hover {
      background: var(--offwhite);
      border-color: var(--mid);
    }

    .form-footer {
      margin-top: 28px;
      text-align: center;
      font-size: 13px;
      color: var(--muted);
    }

    .form-footer a {
      color: var(--blue);
      text-decoration: none;
      font-weight: 600;
      transition: opacity 0.15s;
    }

    .form-footer a:hover {
      opacity: 0.8;
    }

    .divider-section {
      margin: 24px 0;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .divider {
      flex: 1;
      height: 1.5px;
      background: var(--border);
    }

    .divider-text {
      color: var(--muted);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .social-buttons {
      display: flex;
      gap: 10px;
    }

    .btn-social {
      flex: 1;
      padding: 12px 16px;
      background: var(--offwhite);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.15s;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--navy);
      font-weight: 600;
      text-decoration: none;
    }

    .btn-social:hover {
      background: var(--white);
      border-color: var(--mid);
    }

    @media (max-width: 768px) {
      .auth-container {
        flex-direction: column;
      }

      .auth-left-panel {
        padding: 40px 20px;
        min-height: 300px;
        justify-content: flex-end;
      }

      .brand-content h2 {
        font-size: 24px;
      }

      .auth-right-panel {
        padding: 40px 20px;
        justify-content: flex-start;
      }

      .form-wrapper {
        max-width: 100%;
      }
    }

    @media (max-width: 480px) {
      .auth-left-panel,
      .auth-right-panel {
        padding: 24px;
      }

      .form-header h1 {
        font-size: 22px;
      }

      .brand-content h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <!-- Left Panel -->
    <div class="auth-left-panel">
      <div class="brand-logo">✦</div>
      <div class="brand-content">
        <h2>TASKFLOW</h2>
        <p>Organize your work, collaborate with your team, and stay focused on what matters most.</p>
      </div>
    </div>

    <!-- Right Panel -->
    <div class="auth-right-panel">
      <div class="form-wrapper">
        <div class="form-header">
          <h1>Get Started</h1>
          <p>Create a new account to join TASKFLOW</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-input" name="name" placeholder="John Doe" required>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-input" name="email" placeholder="you@example.com" required>
          </div>

          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" class="form-input" name="password" placeholder="••••••••" required>
          </div>

          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-input" name="password_confirmation" placeholder="••••••••" required>
          </div>


          <button type="submit" class="btn btn-primary">Create Account</button>
        </form>

        <div class="form-footer">
          Already have an account? <a href="login.html">Sign in</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>