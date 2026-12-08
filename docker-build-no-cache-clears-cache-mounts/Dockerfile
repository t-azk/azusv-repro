# syntax=docker/dockerfile:1
FROM alpine:3.21
ARG BUST=0
RUN --mount=type=cache,target=/cache \
    echo "BUST=$BUST"; \
    if [ -f /cache/stamp ]; then echo "CACHE HIT: $(cat /cache/stamp)"; \
    else date -u +%FT%TZ > /cache/stamp; echo "CACHE MISS: wrote $(cat /cache/stamp)"; fi
