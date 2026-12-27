#!/bin/sh
set -eu
root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
case "$(uname -s)-$(uname -m)" in
 Linux-x86_64) platform=linux-x86_64; rpath='$ORIGIN' ;;
 Linux-aarch64) platform=linux-aarch64; rpath='$ORIGIN' ;;
 Darwin-arm64) platform=darwin-arm64; rpath='@loader_path' ;;
 *) echo 'Unsupported build host' >&2; exit 1 ;;
esac
dist="$root/dist/$platform"
"${CC:-clang}" -std=c11 -O2 -Wall -Wextra -Werror -I"$dist" "$root/tools/bloodkit-worker.c" -L"$dist" -lblood_core -Wl,-rpath,"$rpath" -o "$dist/bloodkit-worker"
