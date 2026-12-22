CREATE TABLE produitstags (
    produits_id INT,
    tags_id INT,
    PRIMARY KEY(produits_id,tags_id),
    FOREIGN KEY(produits_id) REFERENCES produits(id),
    FOREIGN KEY(tags_id) REFERENCES tags(id)
);