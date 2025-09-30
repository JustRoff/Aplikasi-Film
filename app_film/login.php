<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .Form {
    width: 40%;               
    margin: 50px auto;            
    border: 1px solid #ddd;
    border-radius: 12px;
    background: #ffffff;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.Form label {
    display: block;              
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.Form input[type="text"],
.Form input[type="number"],
.Form input[type="password"],
.Form textarea,
.Form input[type="file"] {
    width: 95%;
    padding: 12px 15px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    outline: none;
    display: block;           
    margin: 0 auto 20px;      
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.Form input[type="text"]:focus,
.Form input[type="number"]:focus,
.Form input[type="password"]:focus,
.Form textarea:focus,
.Form input[type="file"]:focus {
    border-color: #0062ff;
}

.Form textarea {
    height: 100px;            
    resize: vertical;
    font-family: inherit; 
}

.Form input[type="submit"] {
    width: 100%;
    padding: 15px;
    background-color: #0062ff;      
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    display: block;           
    margin: 20px auto;
    transition: background-color 0.3s ease;
    
}

.Form input[type="submit"]:hover {
    background-color: #0052d4;
}

    </style>
</head>
<body>
    <div class="Form">
        <div class="header"> 
        <h1>Form Login</h1>
    </div>
    <form action="proses_login.php" method="post">
        
    <label for="">username</label>
    <input type="text" name="username" id="" required> 

    <label for="">password</label>
    <input type="password" name="password" id="" required>

    <input type="submit" value="Login">
    </form>
    <p></p>
    <p>Tidak Punya akun? <a href="register.php"><button class="orange">Register</button></a></p>
    </div>
</body>
</html>