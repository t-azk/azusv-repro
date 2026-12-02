#!/usr/bin/env bash
cd "$(dirname "$0")"
docker rmi mutation-false-red-repro 2>/dev/null
rm -rf app/vendor app/.phpunit.result.cache
