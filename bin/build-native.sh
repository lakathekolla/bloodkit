#!/bin/sh
set -eu
root=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
case "$(uname -s)-$(uname -m)" in
 Linux-x86_64) platform=linux-x86_64; ext=so ;;
 Linux-aarch64) platform=linux-aarch64; ext=so ;;
 Darwin-arm64) platform=darwin-arm64; ext=dylib ;;
 *) echo 'Unsupported build host' >&2; exit 1 ;;
esac
mkdir -p "$root/dist/$platform"
cd "$root/native"
blood test
blood check
blood lint
BLOOD_CPU=generic blood build blood_core --emit cdylib --emit-header "$root/dist/$platform/blood_core.h" -o "$root/dist/$platform/libblood_core.$ext"
