# GitHub Setup Instructions

## Your repository is ready! Follow these steps to upload to GitHub:

### Step 1: Create a GitHub Repository

1. Go to https://github.com/new
2. Enter a repository name (e.g., `home-accounting-app`)
3. Choose Public or Private
4. **DO NOT** check "Initialize this repository with a README" (you already have one)
5. Click "Create repository"

### Step 2: Connect and Push to GitHub

After creating the repository, GitHub will show you commands. Use these in your terminal:

```bash
# Add the remote repository (replace YOUR_USERNAME and REPO_NAME with your details)
git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git

# Push your code to GitHub
git push -u origin main
```

### Example:
If your username is `john` and repository name is `home-accounting-app`:

```bash
git remote add origin https://github.com/john/home-accounting-app.git
git push -u origin main
```

### If you need to authenticate:
- **Personal Access Token**: Use a GitHub Personal Access Token as your password
  - Go to: Settings > Developer settings > Personal access tokens > Tokens (classic)
  - Generate new token with `repo` scope
- **SSH**: Alternatively, you can use SSH:
  ```bash
  git remote set-url origin git@github.com:YOUR_USERNAME/REPO_NAME.git
  git push -u origin main
  ```

## Quick Command Reference

```bash
# Check current status
git status

# View remote repositories
git remote -v

# Push to GitHub
git push origin main

# Pull latest changes
git pull origin main
```

