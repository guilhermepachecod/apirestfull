#!/bin/bash

# Base URL of the API
BASE_URL="http://10.0.0.12:8000"

# Function to display the menu
show_menu() {
    echo "Select an option:"
    echo "1. List all tokens"
    echo "2. Create a new token"
    echo "3. Delete a token"
    echo "4. List all users"
    echo "5. Create a new user"
    echo "6. Delete a user"
    echo "7. List all products"
    echo "8. Create a new product"
    echo "9. Delete a product"
    echo "10. Edit a product"
    echo "11. List a single product"
    echo "12. Exit"
}

# Main loop
while true; do
    show_menu
    read -p "Enter your choice [1-12]: " choice

    case $choice in
        1)
            echo "Listing all tokens:"
            curl -X GET "$BASE_URL/tokens"
            ;;
        2)
            read -p "Enter the token value: " token_value
            echo "Creating a new token:"
            curl -X POST "$BASE_URL/tokens" -H "Content-Type: application/json" -d "{\"value\": \"$token_value\"}"
            ;;
        3)
            read -p "Enter the token ID to delete: " TOKEN_ID
            echo "Deleting the token with ID $TOKEN_ID:"
            curl -X DELETE "$BASE_URL/tokens/$TOKEN_ID"
            ;;
        4)
            echo "Listing all users:"
            curl -X GET "$BASE_URL/users"
            ;;
        5)
            read -p "Enter the username: " username
            read -p "Enter the password: " password
            echo "Creating a new user:"
            curl -X POST "$BASE_URL/users" -H "Content-Type: application/json" -d "{\"username\": \"$username\", \"password\": \"$password\"}"
            ;;
        6)
            read -p "Enter the user ID to delete: " USER_ID
            echo "Deleting the user with ID $USER_ID:"
            curl -X DELETE "$BASE_URL/users/$USER_ID"
            ;;
        7)
            echo "Listing all products:"
            curl -X GET "$BASE_URL/products"
            ;;
        8)
            read -p "Enter the product name: " product_name
            read -p "Enter the product price: " product_price
            echo "Creating a new product:"
            curl -X POST "$BASE_URL/products" -H "Content-Type: application/json" -d "{\"name\": \"$product_name\", \"price\": $product_price}"
            ;;
        9)
            read -p "Enter the product ID to delete: " PRODUCT_ID
            echo "Deleting the product with ID $PRODUCT_ID:"
            curl -X DELETE "$BASE_URL/products/$PRODUCT_ID"
            ;;
        10)
            read -p "Enter the product ID to edit: " PRODUCT_ID
            read -p "Enter the new product name: " new_product_name
            read -p "Enter the new product price: " new_product_price
            echo "Editing the product with ID $PRODUCT_ID:"
            curl -X PUT "$BASE_URL/products/$PRODUCT_ID" -H "Content-Type: application/json" -d "{\"name\": \"$new_product_name\", \"price\": $new_product_price}"
            ;;
        11)
            read -p "Enter the product ID to list: " PRODUCT_ID
            echo "Listing the product with ID $PRODUCT_ID:"
            curl -X GET "$BASE_URL/products/$PRODUCT_ID"
            ;;
        12)
            echo "Exiting..."
            break
            ;;
        *)
            echo "Invalid option. Please try again."
            ;;
    esac
    echo -e "\n"
done
