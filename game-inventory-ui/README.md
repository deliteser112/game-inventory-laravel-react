# Game Inventory Management - Frontend Task

This repository contains the frontend solution for the Full Stack Developer test task. It's a simple yet robust CRUD (Create, Read, Update, Delete) application for managing a game inventory, built with a focus on clean code, modern React best practices, and a great user experience.

The application connects to a Laravel backend and allows users to view, add, update, and delete game inventory items in a user-friendly table interface.

## Tech Stack

- **Framework:** [React 19](https://react.dev/)
- **Build Tool:** [Vite](https://vitejs.dev/)
- **Language:** [TypeScript](https://www.typescriptlang.org/)
- **Styling:** [Tailwind CSS 4](https://tailwindcss.com/)
- **Component Library:** [shadcn/ui](https://ui.shadcn.com/)
- **Icons:** [Lucide React](https://lucide.dev/guide/packages/lucide-react)
- **Notifications:** [Sonner](https://sonner.emilkowal.ski/)

---

## Features

- **View All Items:** Displays the complete game inventory in a clean, responsive table.
- **Add New Item:** A dialog form allows users to add a new item with a name, type, rarity, and quantity.
- **Update Item Quantity:** Users can update the quantity of an existing item through a dedicated, focused dialog.
- **Delete Item:** Users can delete an item from the inventory.
- **Loading States:** The "Delete" button provides individual loading feedback, preventing duplicate requests and informing the user that their action is being processed.
- **User-Friendly Notifications:** Every action (success or error) provides clear feedback to the user via toast notifications.

---

## Prerequisites

Before you begin, ensure you have the following installed:

- [Node.js](https://nodejs.org/en/) (v20.19.x or later is recommended)
- [npm](https://www.npmjs.com/) or [yarn](https://yarnpkg.com/)
- [Git](https://git-scm.com/)

---

## Getting Started

Follow these steps to get the project running on your local machine.

**1. Install Dependencies**

```bash
npm install
```

**3. Set Up Environment Variables**

Create a new file named .env in the root of the project by copying the example file

```bash
VITE_API_BASE_URL=WRITE-BACKEND-ENDPOINT
```

**4. Run the Development Server**

```bash
npm run dev
```

---

## Available Scripts

- **npm run dev**: Starts the development server with Hot Module Replacement.

- **npm run build**: Compiles the TypeScript and React code for production.

- **npm run lint**: Lints the code to find and fix potential errors.

- **npm run preview**: Starts a local server to preview the production build.
