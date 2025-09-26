# Test_Blog Magento 2 Module

## Description
This module adds blog and comment functionality to the Magento 2 frontend and backend. It allows post and comment management, admin panel integration, and exposes REST APIs for CRUD operations.

## Features
- Post listing and detail in the frontend
- Comment form with CSRF validation
- Post and comment management in the backend
- RESTful APIs for posts and comments
- KnockoutJS for dynamic rendering
- Magento 2 best practices (dependency injection, ViewModels, UI Components)

## Database Tables
Two tables are created in the database:
- **blog_posts**: Stores blog post data (title, content, image, creation date)
- **blog_comments**: Stores comments associated with blog posts.

## Usage
- Access the post listing in the frontend: `/blog`
- Manage posts and comments from the backend
- Consume the REST APIs:
  - `GET /V1/blog/post/:postId`
  - `POST /V1/blog/posts`
  - `GET /V1/blog/all`

## Customization
- Edit templates in `view/frontend/templates/post/`
- Modify styles in `view/frontend/web/css/`
- Adjust logic in ViewModels and Controllers
