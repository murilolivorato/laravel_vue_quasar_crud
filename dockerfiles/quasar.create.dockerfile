FROM node:18-alpine

WORKDIR /app

# Install Quasar CLI globally
RUN npm install -g @quasar/cli

# Keep container running for interactive commands
CMD ["sh"] 