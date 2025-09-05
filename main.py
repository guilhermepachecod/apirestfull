from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import sqlite3
import logging
import bcrypt

app = FastAPI()

# Modelo de dados para os tokens
class Token(BaseModel):
    id: int
    value: str

class User(BaseModel):
    username: str
    password: str

# Modelo de dados para os produtos
class Product(BaseModel):
    id: int
    name: str
    price: float

# Conectar ao banco de dados SQLite
def get_db_connection():
    conn = sqlite3.connect('tokens.db')
    return conn

# Listar todos os tokens
@app.get("/tokens")
def list_tokens():
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("SELECT * FROM tokens")
        tokens = [Token(id=row[0], value=row[1]) for row in c.fetchall()]
        conn.close()
        return tokens
    except sqlite3.Error as e:
        logging.error(f"Error listing tokens: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Criar um novo token
@app.post("/tokens")
def create_token(token: Token):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("INSERT INTO tokens (value) VALUES (?)", (token.value,))
        conn.commit()
        conn.close()
        return token
    except sqlite3.Error as e:
        logging.error(f"Error creating token: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Deletar um token
@app.delete("/tokens/{token_id}")
def delete_token(token_id: int):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("DELETE FROM tokens WHERE id = ?", (token_id,))
        conn.commit()
        if c.rowcount == 0:
            raise HTTPException(status_code=404, detail="Token not found")
        conn.close()
        return {"message": "Token deleted"}
    except sqlite3.Error as e:
        logging.error(f"Error deleting token: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Listar todos os usuários
@app.get("/users")
def list_users():
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("SELECT * FROM users")
        users = [User(id=row[0], username=row[1], password=row[2]) for row in c.fetchall()]
        conn.close()
        return users
    except sqlite3.Error as e:
        logging.error(f"Error listing users: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Criar um novo usuário com senha hash
@app.post("/users")
def create_user(user: User):
    try:
        hashed_password = bcrypt.hashpw(user.password.encode('utf-8'), bcrypt.gensalt())
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("INSERT INTO users (username, password) VALUES (?, ?)", (user.username, hashed_password))
        conn.commit()
        user.id = c.lastrowid
        conn.close()
        return user
    except sqlite3.Error as e:
        logging.error(f"Error creating user: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Deletar um usuário
@app.delete("/users/{user_id}")
def delete_user(user_id: int):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("DELETE FROM users WHERE id = ?", (user_id,))
        conn.commit()
        if c.rowcount == 0:
            raise HTTPException(status_code=404, detail="User not found")
        conn.close()
        return {"message": "User deleted"}
    except sqlite3.Error as e:
        logging.error(f"Error deleting user: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Listar todos os produtos
@app.get("/products")
def list_products():
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("SELECT * FROM products")
        products = [Product(id=row[0], name=row[1], price=row[2]) for row in c.fetchall()]
        conn.close()
        return products
    except sqlite3.Error as e:
        logging.error(f"Error listing products: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Criar um novo produto
@app.post("/products")
def create_product(product: Product):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("INSERT INTO products (name, price) VALUES (?, ?)", (product.name, product.price))
        conn.commit()
        product.id = c.lastrowid  # Atribui o ID gerado ao produto
        conn.close()
        return product
    except sqlite3.Error as e:
        logging.error(f"Error creating product: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Deletar um produto
@app.delete("/products/{product_id}")
def delete_product(product_id: int):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("DELETE FROM products WHERE id = ?", (product_id,))
        conn.commit()
        if c.rowcount == 0:
            raise HTTPException(status_code=404, detail="Product not found")
        conn.close()
        return {"message": "Product deleted"}
    except sqlite3.Error as e:
        logging.error(f"Error deleting product: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Editar um produto
@app.put("/products/{product_id}")
def update_product(product_id: int, product: Product):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("UPDATE products SET name = ?, price = ? WHERE id = ?", (product.name, product.price, product_id))
        conn.commit()
        if c.rowcount == 0:
            raise HTTPException(status_code=404, detail="Product not found")
        conn.close()
        return product
    except sqlite3.Error as e:
        logging.error(f"Error updating product: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Listar um único produto
@app.get("/products/{product_id}")
def get_product(product_id: int):
    try:
        conn = get_db_connection()
        c = conn.cursor()
        c.execute("SELECT * FROM products WHERE id = ?", (product_id,))
        row = c.fetchone()
        conn.close()
        if row is None:
            raise HTTPException(status_code=404, detail="Product not found")
        return Product(id=row[0], name=row[1], price=row[2])
    except sqlite3.Error as e:
        logging.error(f"Error retrieving product: {e}")
        raise HTTPException(status_code=500, detail=str(e))

# Certifique-se de que a tabela 'products' exista no banco de dados
def initialize_db():
    conn = get_db_connection()
    c = conn.cursor()
    c.execute('''
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            price REAL NOT NULL
        )
    ''')
    c.execute('''
        CREATE TABLE IF NOT EXISTS tokens (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            value TEXT NOT NULL
        )
    ''')
    c.execute('''
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL
        )
    ''')
    conn.commit()
    conn.close()

# Inicializar o banco de dados ao iniciar a aplicação
initialize_db()

