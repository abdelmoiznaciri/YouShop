USE YouShop;
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix INT UNSIGNED NOT NULL CHECK (prix > 0),
    quantité_en_stock INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    categories_id INT NOT NULL,
    FOREIGN KEY (categories_id) REFERENCES categories(id)
);