-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Tags Table
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Posts Table
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    image VARCHAR(255),
    views INT DEFAULT 0,
    published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Post Tags Pivot Table
CREATE TABLE IF NOT EXISTS post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

-- Comments Table
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    status ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Likes Table
CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    type ENUM('like', 'dislike') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (post_id, user_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Settings table for blog configuration
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- Test Data
-- Password is 'password' hashed (using default bcrypt cost)
-- You can generate a new hash in PHP: password_hash('password', PASSWORD_DEFAULT)
-- For this example, I'll use a placeholder hash. 
-- In a real scenario, we'd generate this via PHP. 
-- Let's assume the user will register or we use a known hash.
-- Hash for 'password': $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO categories (name, slug) VALUES 
('Technology', 'technology'),
('Life', 'life'),
('Coding', 'coding');

INSERT INTO tags (name, slug) VALUES 
('php', 'php'),
('bootstrap', 'bootstrap'),
('web', 'web');


-- Sample posts with featured images
INSERT INTO posts (user_id, category_id, title, slug, content, image, published) VALUES 
(1, 1, 'Getting Started with Modern Web Development', 'getting-started-with-modern-web-development', 
'Welcome to the exciting world of modern web development! In this post, we will explore the latest trends and technologies that are shaping the future of the web.\n\nWeb development has evolved significantly over the years. From simple static HTML pages to complex, dynamic web applications, the journey has been remarkable. Today\'s developers have access to powerful frameworks, libraries, and tools that make building sophisticated applications easier than ever.\n\nKey technologies to focus on:\n- Frontend: React, Vue.js, Angular\n- Backend: Node.js, PHP, Python\n- Databases: MySQL, PostgreSQL, MongoDB\n- DevOps: Docker, Kubernetes, CI/CD\n\nWhether you\'re a beginner or an experienced developer, there\'s always something new to learn in this field. Stay curious, keep coding, and never stop learning!', 
'technology_featured.png', 1),

(1, 3, 'Top 10 Coding Best Practices Every Developer Should Follow', 'top-10-coding-best-practices', 
'Writing clean, maintainable code is an essential skill for every developer. In this post, we\'ll explore the top 10 best practices that will help you become a better programmer.\n\n1. Write readable code - Your code should be easy to understand\n2. Use meaningful variable names - Avoid abbreviations and single letters\n3. Keep functions small and focused - Each function should do one thing well\n4. Comment when necessary - Explain the "why", not the "what"\n5. Test your code - Unit tests save time in the long run\n6. Use version control - Git is your best friend\n7. Follow coding standards - Consistency is key\n8. Refactor regularly - Don\'t let technical debt pile up\n9. Handle errors gracefully - Always expect the unexpected\n10. Keep learning - Technology evolves rapidly\n\nImplementing these practices will significantly improve the quality of your code and make collaboration with other developers much smoother.', 
'coding_featured.png', 1),

(2, 2, 'Finding Balance: A Guide to Work-Life Harmony', 'finding-balance-work-life-harmony', 
'In today\'s fast-paced world, achieving work-life balance has become more important than ever. This guide will help you find harmony between your professional and personal life.\n\nMany of us struggle with the constant pressure to be productive and available 24/7. However, true success comes from finding a sustainable balance that allows you to thrive in all areas of life.\n\nTips for better work-life balance:\n- Set clear boundaries between work and personal time\n- Prioritize self-care and mental health\n- Learn to say no to non-essential commitments\n- Make time for hobbies and relationships\n- Practice mindfulness and stress management\n- Get enough sleep and exercise regularly\n\nRemember, balance looks different for everyone. Find what works for you and don\'t be afraid to adjust as your circumstances change. Your well-being should always be a priority.', 
'lifestyle_featured.png', 1);

-- Insert default blog name
INSERT INTO settings (setting_key, setting_value) 
VALUES ('blog_name', 'Anter Blog')
ON DUPLICATE KEY UPDATE setting_value = setting_value;
