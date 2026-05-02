#!/bin/bash

# Deployment script for AsikJuga-Bookstore to GitHub
# Repository: https://github.com/yangmuliateguh/Asikjuga-Bookstore.git

set -e

echo "=== Starting deployment to GitHub ==="

# Initialize git repository if not already initialized
if [ ! -d ".git" ]; then
    echo "Initializing git repository..."
    git init
else
    echo "Git repository already initialized."
fi

# Add all files
echo "Adding files to staging area..."
git add .

# Commit changes
echo "Committing changes..."
git commit -m "Initial commit - AsikJuga-Bookstore Laravel project"

git branch -M main

# Add remote repository
echo "Adding remote repository..."
git remote add origin https://github.com/yangmuliateguh/Asikjuga-Bookstore.git

# Push to GitHub (main branch)
echo "Pushing to GitHub..."
git push -u origin main

echo "=== Deployment completed successfully ==="
echo "Project uploaded to: https://github.com/yangmuliateguh/Asikjuga-Bookstore.git"
