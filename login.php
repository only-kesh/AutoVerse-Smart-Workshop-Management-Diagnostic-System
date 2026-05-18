 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutoVerse - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Modern Dark Theme Styling */
        body { 
            background-color: #121212; 
            color: #ffffff; 
            font-family: 'Inter', sans-serif; 
        }
        /* Login Card styling */
        .card { 
            background-color: #1c1c1c; 
            border: 1px solid #333; 
            border-radius: 12px; 
            padding: 40px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6); 
        }
        /* Styling Input Fields for visibility and typing */
        .form-control { 
            background-color: #252525 !important; 
            border: 1px solid #444; 
            color: #ffffff !important; 
            padding: 12px; 
            border-radius: 6px; 
        }
        /* Label styling to pop against dark background */
        .form-label {
            color: #E0E0E0 !important;
            font-size: 14px;
            margin-bottom: 8px;
            display: block;
        }
        /* Custom Blue and White logo colors */
        .text-white-logo { color: #ffffff !important; }
        .text-blue { color: #00A3FF; font-weight: bold; }
        
        /* Modern Action Button */
        .btn-primary { 
            background: linear-gradient(45deg, #0082CC, #00A3FF); 
            border: none; 
            letter-spacing: 1.5px; 
            font-weight: 600; 
            padding: 14px; 
            border-radius: 8px; 
            transition: 0.3s; 
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="col-md-4">
            <div class="card text-center">
                <h2 class="fw-bold mb-2" style="letter-spacing: 3px;">
                    <span class="text-white-logo">AUTO</span><span class="text-blue">VERSE</span>
                </h2>
                <p class="mb-4" style="color: #888; text-transform: uppercase; font-size: 11px; letter-spacing: 2px;">
                    Smart Workshop & Diagnostic System
                </p>
                
                <form action="login_action.php" method="POST">
                    <div class="mb-3 text-start">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-4 text-start">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">SIGN IN</button>
                    
                    <p class="mt-4 small" style="color: #888;">
                        Don't have an account? <a href="register.php" style="color: #00A3FF; text-decoration: none;">Register Now</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>