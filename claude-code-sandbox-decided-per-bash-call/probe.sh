#!/usr/bin/env bash
# 1 呼び出し 1 形で回す。.env の中身は出さず、読めたかとバイト数だけ出す。
label="${1:-bash}"
if [ -e .env ]; then exists=yes; else exists=no; fi
if bytes=$(wc -c 2>/dev/null < .env); then env="read $((bytes)) bytes"; else env=denied; fi
proxy=""
for v in HTTP_PROXY HTTPS_PROXY ALL_PROXY; do
  [ -n "${!v:-}" ] && proxy="${proxy}${v},"
done
proxy="${proxy%,}"
proxy="${proxy:-none}"
if [ -r /proc/net/route ]; then routes=$(($(awk 'NR>1' /proc/net/route | wc -l))); else routes=-1; fi
echo "form=${label} env_exists=${exists} env=${env} proxy=${proxy} routes=${routes}"
