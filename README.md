# ZDSPGC Event Attendance System

A web-based event attendance system for ZDSPGC with face recognition, QR codes, and more.

## Deployment on Render

### Step 1: Push to GitHub

First, initialize git repo:

```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/[your-username]/[repo-name].git
git push -u origin main
```

### Step 2: Deploy to Render

1. Go to [Render.com](https://render.com)
2. Sign up/login
3. Click "New Web Service"
4. Connect your GitHub repo
5. Wait for deployment

### Or Use the render.yaml Blueprint

1. Click "New Blueprint"
2. Connect your GitHub repo
3. Deploy the blueprint

### Post-Deployment Setup

After deployment, visit `/setup.php` to initialize the database tables.

## Features

- Admin panel
- Teacher dashboard
- Student portal with QR codes and face recognition
- Attendance tracking
- Student registration
- Roster management
