<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/LoginPage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Admin.css') }}">
</head>
<body>

    <div class="authPage">
        <div class="auth-form">
            
            <h2>Admin Portal</h2>
            <p>Restricted Access</p>

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           placeholder="Username" 
                           required 
                           autofocus>
                    
                    @error('username')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           placeholder="Password" 
                           required>
                           
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                    
                    @error('login')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="buttons">
                    Enter Dashboard
                </button>
            </form>

        </div>
    </div>

</body>
</html>