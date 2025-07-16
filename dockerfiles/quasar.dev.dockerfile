FROM node:18-alpine

WORKDIR /app

# Install Quasar CLI globally
RUN npm install -g @quasar/cli

# Copy the entire quasar project
COPY frontend/quasar-project/ ./quasar-project/

# Change to the quasar project directory
WORKDIR /app/quasar-project

# Install dependencies
RUN npm install

# Expose port 8080
EXPOSE 8080

# Start the development server with explicit host and port
CMD ["quasar", "dev", "--host", "0.0.0.0", "--port", "8080"] 