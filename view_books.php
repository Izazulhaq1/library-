<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A fun and playful library collection manager. Browse, add, and manage your favorite books with joy!">
    <title>📚 My Fun Book Collection | Playful Library</title>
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

    <div class="container py-5">
        <!-- Header Section with Fun Animation -->
        <div class="text-center mb-5">
            <div class="hero-icon">📚</div>
            <h1 class="page-title mb-3">My Amazing Book Collection</h1>
            <p class="subtitle">Let's explore the wonderful world of books together! ✨</p>
        </div>

        <!-- Stats Bar -->
        <?php
        $count_sql = "SELECT COUNT(*) as total FROM books";
        $count_result = $conn->query($count_sql);
        $total_books = $count_result->fetch_assoc()['total'];
        ?>
        <div class="stats-bar mb-4">
            <div class="stat-item">
                <span class="stat-icon"> 📖 </span>
                <span class="stat-value"><?php echo $total_books; ?></span>
                <span class="stat-label">Books</span>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="header-text">
                <h2 class="section-title mb-1"> 📖 Library Collection</h2>
                <p class="text-muted small mb-0">Manage and browse all your amazing books!</p>
            </div>
            <a href="add_book.php" class="btn btn-premium" id="add-book-btn">Add New Book</a>
        </div>
        
        <div class="card card-premium overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-premium mb-0" id="books-table">
                        <thead>
                            <tr>
                                <th class="ps-4">📕 Book Title</th>
                                <th>✍️ Author</th>
                                <th>💰 Price</th>
                                <th class="text-end pe-4">⚡ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM books";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr class='book-row'>";
                                    echo "<td class='ps-4 text-white-premium fw-bold'>" . htmlspecialchars($row['title']) . "</td>";
                                    echo "<td class='author-cell'>🖊️ " . htmlspecialchars($row['author']) . "</td>";
                                    echo "<td class='price-cell'><span class='price-badge'>$" . number_format($row['price'], 2) . "</span></td>";
                                    echo "<td class='text-end pe-4 actions-cell'>
                                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning-premium btn-sm me-2'>Edit</a>
                                            <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger-premium btn-sm' onclick='return confirm(\"Are you sure you want to delete this book? 🥺\")'>Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-5'>
                                        <div class='empty-state'>
                                            <div class='empty-icon'>📭</div>
                                            <h4>No books yet!</h4>
                                            <p class='text-muted'>Your collection is empty. Let's add some amazing books!</p>
                                            <a href='add_book.php' class='btn btn-premium mt-3'>✨ Add Your First Book</a>
                                        </div>
                                      </td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Fun Footer -->
        <div class="text-center mt-5 footer-fun">
            <p class="mb-0">Made with 💖 for book lovers everywhere!</p>
            <div class="footer-emojis">📚📖📕📗📘📙</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Fun Interactive Effects -->
    <script>
        // Add playful hover sound effect simulation with visual feedback
        document.querySelectorAll('.book-row').forEach((row, index) => {
            row.style.animationDelay = `${0.1 + (index * 0.05)}s`;
        });

        // Add celebration effect when clicking add button
        document.getElementById('add-book-btn')?.addEventListener('click', function(e) {
            // Create burst effect
            const burst = document.createElement('div');
            burst.className = 'click-burst';
            burst.style.cssText = `
                position: fixed;
                left: ${e.clientX}px;
                top: ${e.clientY}px;
                width: 20px;
                height: 20px;
                background: radial-gradient(circle, rgba(255,107,157,0.8), transparent);
                border-radius: 50%;
                pointer-events: none;
                z-index: 9999;
                animation: burst 0.5s ease-out forwards;
            `;
            document.body.appendChild(burst);
            setTimeout(() => burst.remove(), 500);
        });

        // Add keyframe for burst animation
        if (!document.getElementById('burst-style')) {
            const style = document.createElement('style');
            style.id = 'burst-style';
            style.textContent = `
                @keyframes burst {
                    0% { transform: scale(1); opacity: 1; }
                    100% { transform: scale(20); opacity: 0; }
                }
                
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
                    width: 100px;
                    height: 100px;
                    background: linear-gradient(135deg, #ff6b9d, #c44cff);
                    top: 10%;
                    left: 10%;
                    animation: float1 8s ease-in-out infinite;
                }
                
                .shape-2 {
                    width: 150px;
                    height: 150px;
                    background: linear-gradient(135deg, #4facfe, #00f2fe);
                    top: 60%;
                    right: 10%;
                    animation: float2 10s ease-in-out infinite;
                }
                
                .shape-3 {
                    width: 80px;
                    height: 80px;
                    background: linear-gradient(135deg, #ffc857, #ff9a56);
                    bottom: 20%;
                    left: 20%;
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
                
                .hero-icon {
                    font-size: 5rem;
                    animation: heroFloat 3s ease-in-out infinite;
                    display: inline-block;
                }
                
                @keyframes heroFloat {
                    0%, 100% { transform: translateY(0) rotate(-5deg); }
                    50% { transform: translateY(-15px) rotate(5deg); }
                }
                
                .subtitle {
                    font-family: 'Nunito', sans-serif;
                    font-size: 1.2rem;
                    color: rgba(255, 255, 255, 0.9);
                    font-weight: 600;
                }
                
                .stats-bar {
                    display: flex;
                    justify-content: center;
                    gap: 2rem;
                }
                
                .stat-item {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    background: rgba(255, 255, 255, 0.9);
                    padding: 1.5rem 2.5rem;
                    border-radius: 25px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease;
                }
                
                .stat-item:hover {
                    transform: translateY(-5px) scale(1.05);
                    box-shadow: 0 20px 40px rgba(196, 76, 255, 0.3);
                }
                
                .stat-icon {
                    font-size: 2rem;
                    margin-bottom: 0.5rem;
                }
                
                .stat-value {
                    font-family: 'Fredoka', sans-serif;
                    font-size: 2.5rem;
                    font-weight: 700;
                    background: linear-gradient(135deg, #ff6b9d, #c44cff);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                }
                
                .stat-label {
                    font-family: 'Nunito', sans-serif;
                    font-weight: 600;
                    color: #636e72;
                    font-size: 0.9rem;
                }
                
                .section-title {
                    font-family: 'Fredoka', sans-serif;
                    font-size: 1.8rem;
                    color: white !important;
                    -webkit-text-fill-color: white;
                    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
                }
                
                .author-cell {
                    color: #636e72 !important;
                }
                
                .price-badge {
                    display: inline-block;
                    background: linear-gradient(135deg, #5cffbc, #4facfe);
                    color: white;
                    padding: 0.4rem 1rem;
                    border-radius: 20px;
                    font-weight: 700;
                    font-size: 0.9rem;
                    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
                }
                
                .empty-state {
                    padding: 3rem;
                }
                
                .empty-icon {
                    font-size: 5rem;
                    animation: emptyBounce 2s ease-in-out infinite;
                }
                
                @keyframes emptyBounce {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-10px); }
                }
                
                .footer-fun {
                    color: rgba(255, 255, 255, 0.8);
                    font-family: 'Nunito', sans-serif;
                    font-weight: 600;
                }
                
                .footer-emojis {
                    font-size: 2rem;
                    margin-top: 0.5rem;
                    animation: bookWave 3s ease-in-out infinite;
                }
                
                @keyframes bookWave {
                    0%, 100% { transform: scale(1); }
                    50% { transform: scale(1.1); }
                }
            `;
            document.head.appendChild(style);
        }
    </script>
</body>
</html>
