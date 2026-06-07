# ⚡ SummaMove - Your Personal Fitness Evolution

**SummaMove** is a modern, personalized fitness tracking application designed to help users manage their workout routines, track daily achievements, and stay motivated within a growing community of fitness enthusiasts.

---

## 🎯 The Core Concept
The application bridges the gap between a sterile workout log and a personal coach. It provides a warm, interactive environment where users can explore a library of exercises, categorize them, and log their performance (reps, duration, date) in a beautifully designed interface that adapts to the user.

---

## ✨ Key Features (Implemented)

### 👤 Personal Experience
- **Personalized Dashboard**: A dynamic greeting system (Morning/Afternoon/Evening) that welcomes the user by name.
- **User-Specific Tracking**: The dashboard and performance logs are strictly filtered to show only the logged-in user's data.

### 🏋️ Exercise Management
- **Exercise Library**: A comprehensive list of exercises with detailed descriptions and images.
- **Categorization**: Exercises are organized into meaningful categories (e.g., Cardio, Strength, Flexibility, Balance).
- **Smart Uploads**: Support for both external image URLs and direct file uploads from the user's device.

### 📈 Progress Tracking
- **Performance Logs**: Track reps, start/end times, and dates for every exercise.
- **Human-Readable Timestamps**: "2 hours ago" instead of static dates for better context.

### 🌍 Global Ready
- **Multi-Language Support**: Full support for **English (EN)** and **Dutch (NL)** with a seamless language switcher in the navigation bar.

### 🎨 Modern UI/UX
- **Tailwind CSS Design**: A clean, professional, and "friendly" aesthetic with soft shadows, rounded corners, and energetic accent colors.
- **Unified Layouts**: Consistent navigation and styling across all pages (Dashboard, Profile, Exercises, Performances).

---

## 🛠️ Tech Stack
- **Framework**: Laravel 11 (Latest)
- **Database**: SQLite (Portable & Fast)
- **Frontend**: Tailwind CSS & Laravel Breeze
- **Architecture**: MVC with custom FormRequests for clean validation logic.

---

## 🚀 Roadmap: Future Scalability

### 1. 📊 Data Visualization & Analytics
- **Progress Charts**: Integration of **Chart.js** to show visual trends of user performance over weeks/months.
- **Goal Setting**: Allow users to set specific targets (e.g., "50 Push-ups a day") and show a progress bar towards that goal.

### 2. 📱 Mobile Expansion
- **RESTful API**: Develop a specialized API layer using **Laravel Sanctum** to support a future React Native or Flutter mobile application.
- **PWA Support**: Turn the web app into a **Progressive Web App** for offline access and mobile home-screen installation.

### 3. 🤝 Social & Gamification
- **Leaderboards**: Friendly competition by showing top performers in specific categories (with privacy controls).
- **Badges & Achievements**: Reward users with digital badges for consistency (e.g., "7 Day Streak").

### 4. 🤖 AI Integration
- **Smart Recommendations**: An AI-driven engine that suggests exercises based on the user's past performance and goals.

---

## 💻 Installation & Setup

1. **Clone & Install**:
   ```bash
   composer install
   npm install
   ```
2. **Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Database**:
   ```bash
   # Ensure DB_DATABASE=database/database.sqlite in .env
   php artisan migrate:fresh --seed
   ```
4. **Storage**:
   ```bash
   php artisan storage:link
   ```
5. **Run**:
   ```bash
   php artisan serve
   ```

---

*Built with ❤️ for fitness enthusiasts by SummaMove Team.*
