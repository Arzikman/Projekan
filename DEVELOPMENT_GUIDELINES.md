# Sedekah Sampah Application - Development Guidelines

**Document Version:** 1.0  
**Last Updated:** December 21, 2025  
**Project Name:** Sedekah Sampah  
**Repository:** Arzikman/Projekan

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Development Environment Setup](#development-environment-setup)
3. [Project Architecture](#project-architecture)
4. [Directory Structure](#directory-structure)
5. [Development Standards](#development-standards)
6. [Git Workflow](#git-workflow)
7. [Code Style Guidelines](#code-style-guidelines)
8. [Database Guidelines](#database-guidelines)
9. [API Development Standards](#api-development-standards)
10. [Testing Strategy](#testing-strategy)
11. [Documentation Requirements](#documentation-requirements)
12. [Deployment Guidelines](#deployment-guidelines)
13. [Security Best Practices](#security-best-practices)
14. [Performance Optimization](#performance-optimization)
15. [Troubleshooting & Support](#troubleshooting--support)

---

## Project Overview

### Purpose
Sedekah Sampah is a community-driven waste management and donation platform designed to facilitate the collection, sorting, and distribution of recyclable and reusable waste materials to those in need.

### Core Objectives
- Enable community members to donate waste materials
- Create a transparent tracking system for waste donations
- Connect waste donors with recipients and recycling centers
- Promote environmental sustainability and social responsibility
- Build a scalable platform for waste management initiatives

### Key Features
- User registration and profile management
- Waste item cataloging and donation posting
- Location-based matching of donors and recipients
- Real-time notification system
- Admin dashboard for oversight
- Analytics and reporting

---

## Development Environment Setup

### Prerequisites
- **Node.js:** v18.0.0 or higher
- **npm or yarn:** Latest stable version
- **Git:** v2.30.0 or higher
- **Database:** PostgreSQL 12+ or MySQL 8.0+
- **Docker:** Optional but recommended for consistency

### Initial Setup Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/Arzikman/Projekan.git
   cd Projekan
   ```

2. **Install Dependencies**
   ```bash
   npm install
   # or
   yarn install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   # Edit .env with your local settings
   ```

4. **Database Setup**
   ```bash
   npm run db:setup
   npm run db:migrate
   npm run db:seed
   ```

5. **Start Development Server**
   ```bash
   npm run dev
   ```

6. **Verify Setup**
   ```bash
   npm run test
   ```

### Required Environment Variables
```
NODE_ENV=development
PORT=3000
DATABASE_URL=postgresql://user:password@localhost:5432/sedekah_sampah
JWT_SECRET=your_jwt_secret_key
BCRYPT_ROUNDS=10
LOG_LEVEL=debug
CORS_ORIGIN=http://localhost:3000
```

---

## Project Architecture

### Technology Stack

#### Backend
- **Framework:** Node.js with Express.js
- **Language:** JavaScript/TypeScript
- **Database:** PostgreSQL with Sequelize ORM
- **Authentication:** JWT with bcryptjs
- **API Documentation:** Swagger/OpenAPI

#### Frontend (if applicable)
- **Framework:** React or Vue.js
- **State Management:** Redux or Pinia
- **Styling:** Tailwind CSS or CSS Modules
- **Build Tool:** Webpack or Vite

#### DevOps
- **Containerization:** Docker
- **CI/CD:** GitHub Actions
- **Hosting:** AWS, Azure, or DigitalOcean
- **Monitoring:** ELK Stack or CloudWatch

### Architectural Patterns
- **MVC Pattern:** Model-View-Controller for organized code structure
- **Repository Pattern:** For data access abstraction
- **Service Layer Pattern:** For business logic separation
- **Middleware Pattern:** For cross-cutting concerns

---

## Directory Structure

```
Projekan/
├── src/
│   ├── controllers/           # Request handlers
│   │   ├── authController.js
│   │   ├── userController.js
│   │   ├── wasteController.js
│   │   └── donationController.js
│   ├── models/               # Database models
│   │   ├── User.js
│   │   ├── Waste.js
│   │   ├── Donation.js
│   │   └── index.js
│   ├── services/             # Business logic
│   │   ├── authService.js
│   │   ├── userService.js
│   │   ├── wasteService.js
│   │   └── notificationService.js
│   ├── middleware/           # Custom middleware
│   │   ├── authMiddleware.js
│   │   ├── errorHandler.js
│   │   └── validator.js
│   ├── routes/               # API route definitions
│   │   ├── authRoutes.js
│   │   ├── userRoutes.js
│   │   ├── wasteRoutes.js
│   │   └── index.js
│   ├── utils/                # Utility functions
│   │   ├── logger.js
│   │   ├── validators.js
│   │   ├── formatters.js
│   │   └── helpers.js
│   ├── config/               # Configuration files
│   │   ├── database.js
│   │   ├── jwt.js
│   │   ├── email.js
│   │   └── index.js
│   ├── migrations/           # Database migrations
│   ├── seeders/              # Database seeds
│   └── app.js                # Express app setup
├── tests/
│   ├── unit/                 # Unit tests
│   ├── integration/          # Integration tests
│   └── fixtures/             # Test data
├── docs/
│   ├── API.md
│   ├── DATABASE.md
│   └── ARCHITECTURE.md
├── .github/
│   └── workflows/            # GitHub Actions workflows
├── .env.example
├── .gitignore
├── .eslintrc.json
├── package.json
├── docker-compose.yml
└── README.md
```

---

## Development Standards

### Naming Conventions

#### Files and Folders
- **Controllers:** PascalCase with `Controller` suffix
  - Example: `UserController.js`, `WasteController.js`
- **Models:** PascalCase
  - Example: `User.js`, `Donation.js`
- **Services:** camelCase with `Service` suffix
  - Example: `authService.js`, `wasteService.js`
- **Routes:** camelCase with `Routes` suffix
  - Example: `userRoutes.js`, `donationRoutes.js`
- **Middleware:** camelCase with `Middleware` suffix
  - Example: `authMiddleware.js`, `errorHandler.js`
- **Utilities:** camelCase describing function
  - Example: `logger.js`, `validators.js`

#### Variables and Functions
- **Variables:** camelCase
  - Example: `userId`, `wasteItems`, `donationStatus`
- **Constants:** UPPER_SNAKE_CASE
  - Example: `MAX_FILE_SIZE`, `API_TIMEOUT`
- **Functions:** camelCase with descriptive verbs
  - Example: `getUserById()`, `createDonation()`, `validateEmail()`
- **Classes:** PascalCase
  - Example: `UserRepository`, `WasteService`

#### Database
- **Tables:** plural, snake_case
  - Example: `users`, `waste_items`, `donations`
- **Columns:** snake_case
  - Example: `user_id`, `created_at`, `waste_type`
- **Primary Keys:** `id`
- **Foreign Keys:** `{table_name}_id`

### Code Organization Principles
1. **Single Responsibility:** Each file should have one clear purpose
2. **DRY (Don't Repeat Yourself):** Reuse common functionality
3. **KISS (Keep It Simple, Stupid):** Write clear, understandable code
4. **Modularity:** Create reusable, independent modules
5. **Consistency:** Follow established patterns throughout the codebase

---

## Git Workflow

### Branch Naming Convention

```
{type}/{feature-name}

Types:
- feature/   : New feature implementation
- bugfix/    : Bug fixes
- hotfix/    : Critical production fixes
- refactor/  : Code refactoring
- docs/      : Documentation updates
- test/      : Test additions
- chore/     : Build, dependency, or config changes
```

### Branch Examples
- `feature/user-authentication`
- `bugfix/waste-validation-issue`
- `hotfix/critical-security-patch`
- `refactor/api-response-structure`
- `docs/api-documentation`

### Commit Message Convention

Follow the Conventional Commits specification:

```
<type>(<scope>): <subject>

<body>

<footer>
```

**Types:**
- `feat:` A new feature
- `fix:` A bug fix
- `docs:` Documentation only
- `style:` Changes that don't affect code meaning (formatting, semicolons, etc.)
- `refactor:` Code change that neither fixes bugs nor adds features
- `perf:` Code change that improves performance
- `test:` Add missing tests or correct existing tests
- `chore:` Changes to build process, dependencies, or tools

### Commit Examples
```
feat(auth): add JWT token refresh mechanism
fix(waste): resolve validation error in waste item creation
docs(api): update endpoint documentation for donations
refactor(services): improve error handling in user service
test(models): add comprehensive test suite for user model
```

### Pull Request Workflow

1. **Create Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Make Changes and Commit**
   ```bash
   git add .
   git commit -m "feat(scope): description"
   ```

3. **Push to Remote**
   ```bash
   git push origin feature/your-feature-name
   ```

4. **Create Pull Request**
   - Title: Clear, descriptive, follows commit convention
   - Description: Detailed explanation of changes
   - Link related issues
   - Request code review

5. **Code Review and Merge**
   - Address reviewer comments
   - Make requested changes
   - Once approved, squash and merge

---

## Code Style Guidelines

### JavaScript/Node.js Standards

#### Linting Configuration (.eslintrc.json)
```json
{
  "env": {
    "node": true,
    "es2021": true,
    "jest": true
  },
  "extends": ["eslint:recommended"],
  "rules": {
    "indent": ["error", 2],
    "linebreak-style": ["error", "unix"],
    "quotes": ["error", "single", {"avoidEscape": true}],
    "semi": ["error", "always"],
    "no-unused-vars": ["error", {"argsIgnorePattern": "^_"}],
    "no-console": ["warn", {"allow": ["warn", "error"]}],
    "eqeqeq": ["error", "always"],
    "curly": ["error", "all"]
  }
}
```

#### Code Formatting
- **Indentation:** 2 spaces (NOT tabs)
- **Line Length:** Maximum 100 characters
- **Quotes:** Single quotes for consistency
- **Semicolons:** Always include
- **Trailing Commas:** Use in multi-line objects/arrays

#### Function Structure
```javascript
// Good: Clear, well-documented function
/**
 * Fetches a user by their unique identifier
 * @param {number} userId - The unique user ID
 * @param {Object} options - Optional configuration
 * @returns {Promise<User>} User object or null if not found
 * @throws {ValidationError} If userId is invalid
 */
async function getUserById(userId, options = {}) {
  if (!Number.isInteger(userId) || userId <= 0) {
    throw new ValidationError('Invalid user ID');
  }
  
  const user = await User.findByPk(userId);
  return user;
}
```

#### Error Handling
```javascript
// Good: Proper error handling with context
try {
  const result = await userService.createUser(userData);
  return res.status(201).json(result);
} catch (error) {
  if (error instanceof ValidationError) {
    return res.status(400).json({ error: error.message });
  } else if (error instanceof DuplicateError) {
    return res.status(409).json({ error: 'User already exists' });
  }
  logger.error('Unexpected error:', error);
  return res.status(500).json({ error: 'Internal server error' });
}
```

#### Async/Await Best Practices
```javascript
// Good: Clear async/await usage
async function processDonations(donationIds) {
  const donations = await Donation.findAll({ where: { id: donationIds } });
  
  for (const donation of donations) {
    try {
      const result = await processDonation(donation);
      await donation.update({ status: 'processed', result });
    } catch (error) {
      logger.error(`Failed to process donation ${donation.id}:`, error);
      await donation.update({ status: 'failed', error: error.message });
    }
  }
}
```

---

## Database Guidelines

### Schema Design Principles
1. **Normalization:** Minimize data redundancy
2. **Integrity:** Use constraints to ensure data validity
3. **Indexing:** Index frequently queried columns
4. **Scalability:** Design for future growth

### Migration Best Practices

#### Creating Migrations
```bash
npm run db:create-migration -- --name create_users_table
```

#### Migration Template
```javascript
'use strict';

module.exports = {
  async up(queryInterface, Sequelize) {
    await queryInterface.createTable('users', {
      id: {
        type: Sequelize.INTEGER,
        primaryKey: true,
        autoIncrement: true,
        allowNull: false,
      },
      email: {
        type: Sequelize.STRING,
        unique: true,
        allowNull: false,
      },
      password: {
        type: Sequelize.STRING,
        allowNull: false,
      },
      first_name: {
        type: Sequelize.STRING,
        allowNull: false,
      },
      last_name: {
        type: Sequelize.STRING,
        allowNull: false,
      },
      phone_number: {
        type: Sequelize.STRING,
        allowNull: true,
      },
      user_type: {
        type: Sequelize.ENUM('donor', 'recipient', 'admin'),
        defaultValue: 'donor',
      },
      status: {
        type: Sequelize.ENUM('active', 'inactive', 'suspended'),
        defaultValue: 'active',
      },
      created_at: {
        type: Sequelize.DATE,
        defaultValue: Sequelize.NOW,
      },
      updated_at: {
        type: Sequelize.DATE,
        defaultValue: Sequelize.NOW,
      },
    });

    await queryInterface.addIndex('users', ['email']);
    await queryInterface.addIndex('users', ['user_type']);
  },

  async down(queryInterface, Sequelize) {
    await queryInterface.dropTable('users');
  },
};
```

### Core Data Models

#### Users Table
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  phone_number VARCHAR(20),
  address TEXT,
  city VARCHAR(100),
  postal_code VARCHAR(20),
  user_type ENUM('donor', 'recipient', 'admin') DEFAULT 'donor',
  status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (email),
  INDEX (user_type),
  INDEX (status)
);
```

#### Waste Items Table
```sql
CREATE TABLE waste_items (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  waste_type VARCHAR(100),
  category VARCHAR(100),
  quantity INT DEFAULT 1,
  condition ENUM('new', 'good', 'fair', 'poor'),
  image_url VARCHAR(255),
  location POINT NOT NULL,
  address VARCHAR(255),
  status ENUM('available', 'claimed', 'completed') DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX (user_id),
  INDEX (status),
  SPATIAL INDEX (location)
);
```

#### Donations Table
```sql
CREATE TABLE donations (
  id INT PRIMARY KEY AUTO_INCREMENT,
  waste_item_id INT NOT NULL,
  donor_id INT NOT NULL,
  recipient_id INT NOT NULL,
  donation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  completion_date TIMESTAMP,
  status ENUM('pending', 'accepted', 'completed', 'rejected') DEFAULT 'pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (waste_item_id) REFERENCES waste_items(id) ON DELETE CASCADE,
  FOREIGN KEY (donor_id) REFERENCES users(id),
  FOREIGN KEY (recipient_id) REFERENCES users(id),
  INDEX (donor_id),
  INDEX (recipient_id),
  INDEX (status)
);
```

---

## API Development Standards

### REST API Conventions

#### Endpoint Naming
```
GET    /api/v1/users              - List all users
GET    /api/v1/users/:id          - Get specific user
POST   /api/v1/users              - Create new user
PUT    /api/v1/users/:id          - Update user
DELETE /api/v1/users/:id          - Delete user

GET    /api/v1/waste-items        - List waste items
POST   /api/v1/waste-items        - Create waste item
GET    /api/v1/waste-items/:id    - Get specific waste item
PUT    /api/v1/waste-items/:id    - Update waste item
DELETE /api/v1/waste-items/:id    - Delete waste item

POST   /api/v1/donations          - Create donation request
GET    /api/v1/donations/:id      - Get donation details
PUT    /api/v1/donations/:id      - Update donation status
```

### Request/Response Format

#### Standard Request Structure
```json
{
  "data": {
    "field1": "value1",
    "field2": "value2"
  },
  "metadata": {
    "timestamp": "2025-12-21T15:57:03Z"
  }
}
```

#### Standard Response Structure
```json
{
  "success": true,
  "code": 200,
  "message": "Operation successful",
  "data": {
    "id": 1,
    "email": "user@example.com",
    "firstName": "John",
    "lastName": "Doe"
  },
  "metadata": {
    "timestamp": "2025-12-21T15:57:03Z",
    "version": "1.0"
  }
}
```

#### Error Response Structure
```json
{
  "success": false,
  "code": 400,
  "message": "Validation failed",
  "errors": [
    {
      "field": "email",
      "message": "Email is required",
      "code": "REQUIRED"
    },
    {
      "field": "password",
      "message": "Password must be at least 8 characters",
      "code": "MIN_LENGTH"
    }
  ],
  "metadata": {
    "timestamp": "2025-12-21T15:57:03Z"
  }
}
```

### Status Codes
- **2xx Success**
  - `200` OK - Successful GET/PUT/PATCH
  - `201` Created - Successful POST
  - `204` No Content - Successful DELETE
- **4xx Client Errors**
  - `400` Bad Request - Invalid input
  - `401` Unauthorized - Authentication required
  - `403` Forbidden - Authorization failed
  - `404` Not Found - Resource doesn't exist
  - `409` Conflict - Duplicate resource
- **5xx Server Errors**
  - `500` Internal Server Error
  - `503` Service Unavailable

### Query Parameters
```
GET /api/v1/waste-items?
  page=1
  limit=20
  sortBy=created_at
  sortOrder=desc
  status=available
  category=plastic
  search=bottle
```

### Pagination
```json
{
  "success": true,
  "data": [...],
  "pagination": {
    "page": 1,
    "limit": 20,
    "total": 150,
    "pages": 8
  }
}
```

---

## Testing Strategy

### Testing Pyramid
```
        ▲
       /|\
      / | \  Unit Tests (70%)
     /  |  \
    ├───┼───┤
    | Integration Tests (20%)
    ├───────┤
    | E2E Tests (10%)
    └───────┘
```

### Unit Testing

#### Test File Structure
```
tests/
├── unit/
│   ├── controllers/
│   │   └── userController.test.js
│   ├── services/
│   │   └── authService.test.js
│   ├── models/
│   │   └── user.test.js
│   └── utils/
│       └── validators.test.js
```

#### Unit Test Example
```javascript
const { expect } = require('chai');
const sinon = require('sinon');
const userService = require('../../src/services/userService');
const User = require('../../src/models/User');

describe('UserService', () => {
  describe('getUserById', () => {
    it('should return user when valid ID is provided', async () => {
      const mockUser = { id: 1, email: 'user@example.com', firstName: 'John' };
      sinon.stub(User, 'findByPk').resolves(mockUser);

      const result = await userService.getUserById(1);

      expect(result).to.deep.equal(mockUser);
      expect(User.findByPk.calledWith(1)).to.be.true;

      User.findByPk.restore();
    });

    it('should throw error when invalid ID is provided', async () => {
      try {
        await userService.getUserById(-1);
        expect.fail('Should have thrown error');
      } catch (error) {
        expect(error.message).to.include('Invalid user ID');
      }
    });
  });
});
```

### Integration Testing

```javascript
const request = require('supertest');
const app = require('../../src/app');
const User = require('../../src/models/User');

describe('User API - Integration Tests', () => {
  before(async () => {
    await User.sequelize.sync({ force: true });
  });

  describe('POST /api/v1/users', () => {
    it('should create a new user', async () => {
      const response = await request(app)
        .post('/api/v1/users')
        .send({
          email: 'test@example.com',
          password: 'Password123!',
          firstName: 'John',
          lastName: 'Doe',
        });

      expect(response.status).to.equal(201);
      expect(response.body.data.email).to.equal('test@example.com');
    });

    it('should return 400 for invalid email', async () => {
      const response = await request(app)
        .post('/api/v1/users')
        .send({
          email: 'invalid-email',
          password: 'Password123!',
          firstName: 'John',
          lastName: 'Doe',
        });

      expect(response.status).to.equal(400);
      expect(response.body.success).to.be.false;
    });
  });
});
```

### Running Tests
```bash
npm test                    # Run all tests
npm run test:unit          # Run unit tests only
npm run test:integration   # Run integration tests only
npm run test:coverage      # Generate coverage report
npm run test:watch        # Watch mode for development
```

---

## Documentation Requirements

### README.md Template
```markdown
# Sedekah Sampah

Brief description of the project...

## Features
- Feature 1
- Feature 2

## Getting Started

### Prerequisites
- Node.js v18+
- npm/yarn

### Installation
[Installation steps]

### Usage
[Usage examples]

## API Documentation
See [API.md](./docs/API.md) for detailed API documentation.

## Contributing
See [CONTRIBUTING.md](./CONTRIBUTING.md)

## License
[License information]
```

### API Documentation (Swagger/OpenAPI)
```yaml
openapi: 3.0.0
info:
  title: Sedekah Sampah API
  version: 1.0.0
  description: Community waste donation and management API

paths:
  /api/v1/users:
    post:
      summary: Create a new user
      tags:
        - Users
      requestBody:
        required: true
        content:
          application/json:
            schema:
              $ref: '#/components/schemas/CreateUserRequest'
      responses:
        '201':
          description: User created successfully
          content:
            application/json:
              schema:
                $ref: '#/components/schemas/User'
        '400':
          description: Validation error

components:
  schemas:
    CreateUserRequest:
      type: object
      required:
        - email
        - password
        - firstName
        - lastName
      properties:
        email:
          type: string
          format: email
        password:
          type: string
          minLength: 8
        firstName:
          type: string
        lastName:
          type: string
```

### Code Comments
```javascript
/**
 * Validates and creates a new waste item listing
 * @param {Object} wasteData - The waste item data
 * @param {string} wasteData.title - Item title (required)
 * @param {string} wasteData.description - Item description
 * @param {string} wasteData.category - Waste category (e.g., 'plastic', 'paper')
 * @param {number} wasteData.quantity - Quantity of items
 * @returns {Promise<WasteItem>} Created waste item
 * @throws {ValidationError} If data is invalid
 * @throws {DatabaseError} If database operation fails
 * @example
 * const waste = await wasteService.createWaste({
 *   title: 'Used Plastic Bottles',
 *   description: 'Clean, food-grade plastic bottles',
 *   category: 'plastic',
 *   quantity: 10
 * });
 */
async function createWaste(wasteData) {
  // Validation logic...
  // Creation logic...
}
```

---

## Deployment Guidelines

### Environment Stages
1. **Development:** Local development environment
2. **Staging:** Pre-production testing environment
3. **Production:** Live environment serving users

### Pre-Deployment Checklist
- [ ] All tests passing
- [ ] Code review approved
- [ ] Security audit completed
- [ ] Performance testing passed
- [ ] Database migrations verified
- [ ] Environment variables configured
- [ ] Backup created
- [ ] Rollback plan documented

### Deployment Process

#### Using Docker
```bash
# Build image
docker build -t sedekah-sampah:latest .

# Run container
docker run -d \
  --name sedekah-sampah \
  -p 3000:3000 \
  -e NODE_ENV=production \
  -e DATABASE_URL=postgresql://... \
  sedekah-sampah:latest
```

#### Using Docker Compose
```bash
docker-compose -f docker-compose.prod.yml up -d
```

#### Manual Deployment
```bash
# Pull latest code
git pull origin main

# Install dependencies
npm ci --production

# Run migrations
npm run db:migrate

# Start application
npm start
```

### Monitoring Post-Deployment
- Check application health endpoint
- Monitor error logs
- Verify database connectivity
- Test critical user flows
- Monitor system resource usage

---

## Security Best Practices

### Authentication & Authorization

#### Password Security
```javascript
// Use bcrypt for password hashing
const bcrypt = require('bcryptjs');

async function hashPassword(password) {
  const salt = await bcrypt.genSalt(10);
  return bcrypt.hash(password, salt);
}

async function verifyPassword(password, hash) {
  return bcrypt.compare(password, hash);
}
```

#### JWT Token Management
```javascript
const jwt = require('jsonwebtoken');

function generateToken(userId) {
  return jwt.sign(
    { userId, type: 'access' },
    process.env.JWT_SECRET,
    { expiresIn: '1h' }
  );
}

function verifyToken(token) {
  try {
    return jwt.verify(token, process.env.JWT_SECRET);
  } catch (error) {
    throw new AuthenticationError('Invalid token');
  }
}
```

### Input Validation & Sanitization
```javascript
const validator = require('validator');

function validateEmail(email) {
  if (!validator.isEmail(email)) {
    throw new ValidationError('Invalid email format');
  }
  return validator.normalizeEmail(email);
}

function validatePassword(password) {
  if (password.length < 8) {
    throw new ValidationError('Password must be at least 8 characters');
  }
  if (!/[A-Z]/.test(password)) {
    throw new ValidationError('Password must contain uppercase letter');
  }
  if (!/[0-9]/.test(password)) {
    throw new ValidationError('Password must contain number');
  }
  return true;
}
```

### SQL Injection Prevention
```javascript
// Bad: Vulnerable to SQL injection
const query = `SELECT * FROM users WHERE email = '${email}'`;

// Good: Using parameterized queries
const user = await User.findOne({
  where: { email: email }
});

// Good: Using ORM prevents SQL injection
```

### CORS Configuration
```javascript
const cors = require('cors');

app.use(cors({
  origin: process.env.CORS_ORIGIN?.split(','),
  credentials: true,
  methods: ['GET', 'POST', 'PUT', 'DELETE'],
  allowedHeaders: ['Content-Type', 'Authorization']
}));
```

### Rate Limiting
```javascript
const rateLimit = require('express-rate-limit');

const limiter = rateLimit({
  windowMs: 15 * 60 * 1000, // 15 minutes
  max: 100, // limit each IP to 100 requests per windowMs
  message: 'Too many requests, please try again later'
});

app.post('/api/v1/login', limiter, authController.login);
```

### HTTPS & Security Headers
```javascript
const helmet = require('helmet');

app.use(helmet());
// Sets various HTTP headers for security:
// - X-Content-Type-Options
// - X-Frame-Options
// - X-XSS-Protection
// - Strict-Transport-Security
```

### Sensitive Data Protection
```javascript
// Never log sensitive information
logger.info(`User login: ${user.email}`); // OK
logger.info(`User password: ${password}`); // NEVER!

// Use environment variables for secrets
const apiKey = process.env.API_KEY; // From .env file

// Mask sensitive fields in responses
function sanitizeUser(user) {
  const { password, ...safe } = user;
  return safe;
}
```

---

## Performance Optimization

### Database Optimization

#### Indexing Strategy
```javascript
// Create indexes for frequently queried fields
await sequelize.query(`
  CREATE INDEX idx_users_email ON users(email);
  CREATE INDEX idx_waste_items_status ON waste_items(status);
  CREATE INDEX idx_donations_donor_id ON donations(donor_id);
  CREATE INDEX idx_donations_created_at ON donations(created_at);
`);
```

#### Query Optimization
```javascript
// Bad: N+1 query problem
const donations = await Donation.findAll();
for (const donation of donations) {
  donation.donor = await User.findByPk(donation.donor_id); // N queries!
}

// Good: Eager loading
const donations = await Donation.findAll({
  include: [{
    model: User,
    as: 'donor',
    attributes: ['id', 'email', 'firstName']
  }]
});
```

#### Pagination
```javascript
// Prevent fetching entire dataset
const page = req.query.page || 1;
const limit = Math.min(req.query.limit || 20, 100);
const offset = (page - 1) * limit;

const { rows, count } = await WasteItem.findAndCountAll({
  limit,
  offset,
  order: [['created_at', 'DESC']]
});
```

### Caching Strategy

#### Redis Caching
```javascript
const redis = require('redis');
const client = redis.createClient(process.env.REDIS_URL);

async function getCachedUser(userId) {
  const cached = await client.get(`user:${userId}`);
  if (cached) return JSON.parse(cached);
  
  const user = await User.findByPk(userId);
  await client.setex(`user:${userId}`, 3600, JSON.stringify(user));
  return user;
}
```

### API Response Optimization

#### Selective Field Loading
```javascript
// Allow clients to request only needed fields
GET /api/v1/users?fields=id,email,firstName

const fields = req.query.fields?.split(',');
const user = await User.findByPk(userId, {
  attributes: fields || undefined
});
```

#### Compression
```javascript
const compression = require('compression');
app.use(compression());
```

### Frontend Performance

#### API Response Size
```javascript
// Bad: Returning all fields
res.json(users); // All 50 fields

// Good: Return only necessary fields
res.json(users.map(u => ({
  id: u.id,
  email: u.email,
  name: `${u.firstName} ${u.lastName}`
})));
```

---

## Troubleshooting & Support

### Common Issues & Solutions

#### Database Connection Issues
```bash
# Verify connection string
echo $DATABASE_URL

# Test connection
npm run db:test-connection

# Check credentials
psql -h localhost -U postgres -d sedekah_sampah
```

#### Port Already in Use
```bash
# Find process using port 3000
lsof -i :3000

# Kill the process
kill -9 <PID>
```

#### Module Not Found
```bash
# Clear node_modules and reinstall
rm -rf node_modules package-lock.json
npm install

# Check for typos in require statements
```

### Debug Mode
```bash
# Run with debug logging
DEBUG=* npm run dev

# Run with specific debug namespace
DEBUG=sedekah:* npm run dev
```

### Support Channels
1. **GitHub Issues:** Report bugs and request features
2. **Documentation:** Check docs/ directory for detailed guides
3. **Team Communication:** Use project discussion channel
4. **Code Review:** Request help during PR reviews

### Useful Commands
```bash
npm run dev              # Start development server
npm test                 # Run all tests
npm run lint             # Check code style
npm run lint:fix         # Fix code style issues
npm run db:migrate       # Run pending migrations
npm run db:rollback      # Undo last migration
npm run db:seed          # Populate with sample data
npm run build            # Build for production
npm start                # Start production server
npm run docs:generate    # Generate API documentation
```

---

## Conclusion

This development guideline document serves as the foundation for implementing and maintaining the Sedekah Sampah application. All team members should familiarize themselves with these standards and practices to ensure:

- **Consistency** across the codebase
- **Quality** in code and functionality
- **Security** in data handling and API design
- **Maintainability** for future development
- **Scalability** to support growth

### Document Updates
This document should be reviewed and updated quarterly or when significant changes are made to the development process.

**Last Updated:** December 21, 2025  
**Next Review:** March 21, 2026

---

## Additional Resources

- [Express.js Documentation](https://expressjs.com/)
- [Sequelize ORM Guide](https://sequelize.org/)
- [PostgreSQL Best Practices](https://www.postgresql.org/docs/)
- [JWT Authentication](https://jwt.io/)
- [REST API Best Practices](https://restfulapi.net/)
- [Security Best Practices](https://owasp.org/www-project-top-ten/)

---

**Document Version:** 1.0  
**Status:** Active  
**Maintained By:** Arzikman Development Team
