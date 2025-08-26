# IP Address Display

This is a very simple web application that displays the IP address of the visiting user.

## Docker Image

The application is available as a prebuilt Docker image:

    0a3ecb9afb/app-ip:latest

The application is packaged as a single **Alpine-based Docker image** with:

- **PHP-FPM** for running PHP scripts
- **nginx** as the web server
- Fully configurable via environment variables (e.g., `TRUSTED_PROXY`, `APP_ROOT`, `SERVER_NAME`)
- Designed to run behind a reverse proxy like **Traefik**, correctly showing the real client IP.

## Running the Application with Docker

1.  **Run:** ```docker compose up -d```
2.  **Access:** Open the application in your web browser by navigating to the URL of your web server (e.g., `http://localhost:8080/`).

---

## Building Production Image

If you want to build and push the image yourself:

```bash
docker buildx build --platform linux/arm64 -f docker/Dockerfile \
    -t 0a3ecb9afb/app-ip:1.0.0 \
    -t 0a3ecb9afb/app-ip:latest --push .
```

The resulting image contains both nginx + PHP-FPM in a single container and is ready for production deployment.
