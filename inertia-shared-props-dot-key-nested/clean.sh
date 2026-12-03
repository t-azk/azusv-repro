#!/usr/bin/env bash
cd "$(dirname "$0")"
docker rmi inertia-dot-key-repro 2>/dev/null
rm -rf app
