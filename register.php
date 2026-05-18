 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutoVerse - Professional Diagnostic UI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Overall background - Dark Charcoal for that diagnostic tool feel */
        body { 
            background-color: #121212; 
            color: #E0E0E0; 
            font-family: 'Inter', sans-serif; 
        }
        
        /* Card with subtle contrast and glow */
        .card { 
            background-color: #1c1c1c; 
            border: 1px solid #333; 
            border-radius: 12px; 
            padding: 40px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
        }
        
        /* Labels - Silver White for clear visibility */
        .form-label { 
            color: #E0E0E0 !important; 
            font-weight: 500; 
            font-size: 14px;
            margin-bottom: 8px; 
        }
        
        /* Inputs - Dark gray background to keep the Dark Theme consistent */
        .form-control { 
            background-color: #252525 !important; 
            border: 1px solid #444; 
            color: #ffffff !important; 
            border-radius: 6px; 
            padding: 12px; 
        }
        .form-control:focus { 
            background-color: #2a2a2a !important; 
            border-color: #00A3FF; 
            box-shadow: 0 0 8px rgba(0, 163, 255, 0.2); 
            outline: none;
        }

        /* Improved Primary Button - Fixed the "size & spacing" issue */
        .btn-primary { 
            background: linear-gradient(45deg, #0082CC, #00A3FF); /* Subtle gradient for depth */
            border: none; 
            font-weight: 500; /* Medium weight looks cleaner than heavy bold */
            text-transform: uppercase;
            letter-spacing: 2px; /* Increased spacing to remove the "crowded" look */
            font-size: 13px; /* Slightly smaller font makes it look more premium */
            border-radius: 8px; 
            transition: 0.4s ease; 
            padding: 15px; 
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(0, 163, 255, 0.2);
        }
        .btn-primary:hover { 
            background: linear-gradient(45deg, #00A3FF, #0082CC);
            transform: translateY(-2px); 
            box-shadow: 0 6px 20px rgba(0, 163, 255, 0.4);
        }

        /* Logo Branding */
        .text-white { color: #ffffff !important; }
        .text-blue { color: #00A3FF; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="col-md-5">
            <div class="card">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="letter-spacing: 4px;">
                        <span class="text-white">AUTO</span><span class="text-blue">VERSE</span>
                    </h2>
                    <p style="color: #888; font-size: 11px; text-transform: uppercase; letter-spacing: 2px;">
                        Smart Workshop & Diagnostic System
                    </p>
                </div>
                
                <form action="register_action.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">CREATE ACCOUNT</button>
                    
                    <p class="text-center mt-4 small" style="color: #888;">
                        Already registered? <a href="login.php" style="color: #00A3FF; text-decoration: none; font-weight: 500;">Sign In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>