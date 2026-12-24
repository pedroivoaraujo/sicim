FROM node:24-alpine

WORKDIR /app

EXPOSE 5173

CMD ["sh", "-c", "if [ ! -d node_modules/.bin ]; then npm install; fi && npm run dev -- --host 0.0.0.0 --port 5173"]
