<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Add a new book to your fun library collection. Share your favorite books with joy!">
    <title>✨ Add New Book | Playful Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Decorative floating shapes -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
        <div class="row justify-content-center w-100">
            <div class="col-md-7 col-lg-5">
                <div class="card card-premium" id="add-book-card">
                    <div class="card-header card-header-premium text-center">
                        <div class="header-icon">📕</div>
                        <h4 class="mb-0">Add New Book</h4>
                        <p class="text-white-50 mt-2 mb-0 small">Share a new adventure with your collection! 🌟</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="insert.php" method="POST" onsubmit="return validateForm()" id="book-form">
                            <div class="mb-4 form-group">
                                <label for="title" class="form-label">📚 Book Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="What's the book called? ✨" required>
                                <div id="titleHelp" class="form-text text-danger" style="display:none;">Oops! Title should only contain letters and spaces 📝</div>
                            </div>
                            <div class="mb-4 form-group">
                                <label for="author" class="form-label">✍️ Author Name</label>
                                <input type="text" class="form-control" id="author" name="author" placeholder="Who wrote this masterpiece? 🖊️" required>
                                <div id="authorHelp" class="form-text text-danger" style="display:none;">Author name should only contain letters 😊</div>
                            </div>
                            <div class="mb-4 form-group">
                                <label for="price" class="form-label">💰 Price ($)</label>
                                <input type="number" class="form-control" id="price" name="price" placeholder="How much does it cost? 💵" step="0.01" required>
                                <div id="priceHelp" class="form-text text-danger" style="display:none;">Price must be greater than 0 💸</div>
                            </div>
                            <div class="d-grid gap-3 mt-4">
                                <button type="submit" class="btn btn-premium" id="submit-btn">Add to Collection</button>
                                <a href="view_books.php" class="btn btn-secondary-premium text-center">🔙 Back to Library</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Fun tip section -->
                <div class="tip-card mt-4">
                    <div class="tip-icon">💡</div>
                    <p class="tip-text">Pro tip: Add your favorite books first! They deserve a special spot in your collection.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            let isValid = true;
            
            // Validate Title (Alphabets and spaces only)
            const title = document.getElementById('title').value;
            const titleRegex = /^[A-Za-z\s]+$/;
            if (!titleRegex.test(title)) {
                document.getElementById('titleHelp').style.display = 'block';
                document.getElementById('title').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('titleHelp').style.display = 'none';
                document.getElementById('title').classList.remove('is-invalid');
                document.getElementById('title').classList.add('is-valid');
            }

            // Validate Author (Alphabets and spaces)
            const author = document.getElementById('author').value;
            const authorRegex = /^[A-Za-z\s]+$/; 
            if (!authorRegex.test(author)) {
                document.getElementById('authorHelp').style.display = 'block';
                document.getElementById('author').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('authorHelp').style.display = 'none';
                document.getElementById('author').classList.remove('is-invalid');
                document.getElementById('author').classList.add('is-valid');
            }

            // Validate Price (> 0)
            const price = parseFloat(document.getElementById('price').value);
            if (price <= 0) {
                document.getElementById('priceHelp').style.display = 'block';
                document.getElementById('price').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('priceHelp').style.display = 'none';
                document.getElementById('price').classList.remove('is-invalid');
                document.getElementById('price').classList.add('is-valid');
            }

            if (isValid) {
                // Add success animation
                document.getElementById('add-book-card').classList.add('success-shake');
            }

            return isValid;
        }

        // Add real-time validation feedback
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
        }
        
        .shape-1 {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ff6b9d, #c44cff);
            top: 15%;
            left: 8%;
            animation: float1 8s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 180px;
            height: 180px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            top: 50%;
            right: 5%;
            animation: float2 10s ease-in-out infinite;
        }
        
        .shape-3 {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #ffc857, #ff9a56);
            bottom: 15%;
            left: 15%;
            animation: float3 7s ease-in-out infinite;
        }
        
        @keyframes float1 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, -30px) rotate(180deg); }
        }
        
        @keyframes float2 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-40px, 20px) rotate(-180deg); }
        }
        
        @keyframes float3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -40px) scale(1.2); }
        }
        
        .header-icon {
            font-size: 4rem;
            animation: bookBounce 2s ease-in-out infinite;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        @keyframes bookBounce {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            25% { transform: translateY(-10px) rotate(0deg); }
            50% { transform: translateY(0) rotate(5deg); }
            75% { transform: translateY(-5px) rotate(0deg); }
        }
        
        .form-group {
            transition: all 0.3s ease;
        }
        
        .form-group.focused {
            transform: scale(1.02);
        }
        
        .form-control.is-valid {
            border-color: #5cffbc !important;
            background: linear-gradient(145deg, rgba(92, 255, 188, 0.1), #ffffff) !important;
        }
        
        .form-control.is-invalid {
            border-color: #ff6b6b !important;
            animation: inputShake 0.4s ease-in-out;
        }
        
        @keyframes inputShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .success-shake {
            animation: successPop 0.5s ease-in-out;
        }
        
        @keyframes successPop {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .tip-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.6s ease-out 0.3s backwards;
        }
        
        .tip-icon {
            font-size: 2rem;
            animation: tipPulse 2s ease-in-out infinite;
        }
        
        @keyframes tipPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        .tip-text {
            color: white;
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
            margin: 0;
            font-size: 0.95rem;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</body>
</html>
