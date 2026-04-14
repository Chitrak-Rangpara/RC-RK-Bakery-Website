-- database.sql
CREATE DATABASE rc_rk_bakery;
USE rc_rk_bakery;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    mobile VARCHAR(15) UNIQUE,
    password VARCHAR(255),
    role ENUM('customer', 'admin') DEFAULT 'customer',
    verification_code VARCHAR(10),
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, mobile, password, role, is_verified) VALUES 
('Admin', 'admin@rcrkbakery.com', '8866013076', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', TRUE);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Cart table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total_amount DECIMAL(10,2),
    delivery_fee DECIMAL(10,2) DEFAULT 50.00,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert initial data
INSERT INTO categories (name, slug) VALUES 
('Breads', 'bread'),
('Pastries', 'pastry'),
('Cakes', 'cake'),
('Cookies', 'cookie');

-- Insert sample products
INSERT INTO products (name, description, price, category_id, image) VALUES
('Classic French Baguette', 'Traditional French-style baguette with crispy crust and soft interior', 60.00, 1, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/717f2d00-2b81-47b6-964e-e54a1e45a265.png'),
('Chocolate Croissant', 'Flaky croissant filled with rich dark chocolate', 80.00, 2, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a4706ebf-9f8c-4b13-8785-a49abe943358.png'),
('Red Velvet Cake (6-inch)', 'Moist red velvet cake with cream cheese frosting', 550.00, 3, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/30749bbc-a894-42e4-b86d-72321b040d1f.png'),
('Chocolate Chip Cookie', 'Classic cookie loaded with chocolate chips', 30.00, 4, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b0919741-6f00-4ece-8b8f-ff7c3ee9c969.png'),
('Whole Wheat Loaf', 'Healthy whole wheat bread perfect for sandwiches', 90.00, 1, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/57fd8d20-7b56-4cdf-bf27-af0290d86f53.png'),
('Almond Danish', 'Puff pastry filled with almond paste and sliced almonds', 100.00, 2, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/8d906c94-d103-4104-8024-52017a8bbe1b.png'),
('Carrot Cake (6-inch)', 'Moist carrot cake with cream cheese frosting and walnuts', 500.00, 3, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/46e56d13-e7f0-4342-80ea-ac19f3e3f93a.png'),
('Macarons (6-pack)', 'Assorted French macarons in various flavors', 300.00, 2, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d4273744-b9a7-44fa-a959-af559eee8d0b.png'),
('Sourdough Loaf', 'Artisan sourdough with perfect crust and tangy flavor', 120.00, 1, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/00a796b4-6ed8-4e77-9179-2c420563ad9c.png'),
('Eclair', 'Choux pastry filled with vanilla custard and chocolate glaze', 80.00, 2, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/00e0bcfb-03a0-4593-b194-051f6a24b416.png'),
('Oatmeal Raisin Cookie', 'Chewy oatmeal cookie with plump raisins', 30.00, 4, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/aa5aec82-e8eb-44d1-a88f-d9cb10921267.png'),
('Black Forest Cake (6-inch)', 'Chocolate cake with cherries and whipped cream', 600.00, 3, 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/268b2f71-bc9a-44a9-b86b-5f4e8039c3e5.png');