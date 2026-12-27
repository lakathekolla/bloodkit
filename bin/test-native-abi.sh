#!/bin/sh
set -eu
root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
case "$(uname -s)-$(uname -m)" in
 Linux-x86_64) platform=linux-x86_64 ;;
 Linux-aarch64) platform=linux-aarch64 ;;
 Darwin-arm64) platform=darwin-arm64 ;;
 *) echo "Unsupported host" >&2; exit 1 ;;
esac
dist="$root/dist/$platform"
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT HUP INT TERM
"${CC:-clang}" -std=c11 -Wall -Wextra -Werror -I"$dist" "$root/tests/native_abi.c" -L"$dist" -lblood_core -Wl,-rpath,"$dist" -o "$tmp/test-native-abi"
"$tmp/test-native-abi"
