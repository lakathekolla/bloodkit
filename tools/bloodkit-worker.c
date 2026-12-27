/* One operation per process. Input: little-endian signed int32 stream (stdin). */
#include "blood_core.h"
#include <errno.h>
#include <inttypes.h>
#include <stdbool.h>
#include <stdio.h>
#include <stdlib.h>
#include <string.h>

#define LIMIT 1000000u

static int fail(const char *message) {
    fprintf(stderr, "bloodkit-worker: %s\n", message);
    return EXIT_FAILURE;
}

int main(int argc, char **argv) {
    if (argc != 3 || (strcmp(argv[1], "sum") != 0 && strcmp(argv[1], "count") != 0))
        return fail("usage: bloodkit-worker sum|count MINIMUM < int32-le.bin");

    errno = 0;
    char *end;
    intmax_t parsed = strtoimax(argv[2], &end, 10);
    if (errno != 0 || end == argv[2] || *end != '\0' ||
        parsed < INT32_MIN || parsed > INT32_MAX)
        return fail("minimum must be a signed int32");
    int32_t minimum = (int32_t)parsed;

    int32_t *values = malloc(LIMIT * sizeof(*values));
    if (values == NULL) return fail("allocation failed");
    size_t len = 0;
    unsigned char chunk[4];
    size_t n;
    while ((n = fread(chunk, 1, sizeof(chunk), stdin)) == sizeof(chunk)) {
        if (len == LIMIT) {
            free(values);
            return fail("input exceeds one million int32 values");
        }
        uint32_t bits = (uint32_t)chunk[0] | ((uint32_t)chunk[1] << 8) |
                        ((uint32_t)chunk[2] << 16) | ((uint32_t)chunk[3] << 24);
        /* Avoid implementation-defined uint32_t to int32_t conversion. */
        int64_t signed_value = bits <= INT32_MAX ? (int64_t)bits :
                               (int64_t)bits - INT64_C(4294967296);
        values[len++] = (int32_t)signed_value;
    }
    if (n != 0 || ferror(stdin)) {
        free(values);
        return fail("input is truncated or unreadable");
    }
    uint32_t abi = lx_blood_abi_version();
    if (blood_last_trap_code() != 0 || abi != 1) {
        free(values);
        return fail("native ABI mismatch or initialization trap");
    }

    bool count = strcmp(argv[1], "count") == 0;
    int64_t result = count ? lx_blood_count_at_least(values, len, minimum)
                           : lx_blood_sum_at_least(values, len, minimum);
    int32_t trap = blood_last_trap_code();
    free(values);
    if (trap != 0) return fail("native runtime trap");
    if (printf("%" PRId64 "\n", result) < 0 || fflush(stdout) != 0)
        return fail("unable to write result");
    return EXIT_SUCCESS;
}
