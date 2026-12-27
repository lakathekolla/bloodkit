/* Foreign caller smoke test: validates the generated ABI independently of PHP. */
#include "blood_core.h"
#include <inttypes.h>
#include <stdio.h>
#include <stdlib.h>

static void expect(int64_t expected, int64_t actual) {
    int32_t trap = blood_last_trap_code();
    if (trap != 0 || actual != expected) {
        fprintf(stderr, "native ABI mismatch: expected %" PRId64
                ", got %" PRId64 ", trap %" PRId32 "\n", expected, actual, trap);
        exit(EXIT_FAILURE);
    }
}

int main(void) {
    expect(1, lx_blood_abi_version());
    const int32_t values[] = {-7, 0, 3, 9};
    const int32_t extremes[] = {INT32_MAX, INT32_MAX, INT32_MIN, INT32_MIN};
    expect(12, lx_blood_sum_at_least(values, 4, 3));
    expect(5, lx_blood_sum_at_least(values, 4, -7));
    expect(0, lx_blood_sum_at_least(values, 0, 0));
    expect(INT64_C(4294967294), lx_blood_sum_at_least(extremes, 4, 0));
    expect(-2, lx_blood_sum_at_least(extremes, 4, INT32_MIN));
    expect(2, lx_blood_count_at_least(values, 4, 3));
    expect(0, lx_blood_count_at_least(values, 0, 0));
    expect(2, lx_blood_count_at_least(extremes, 4, INT32_MAX));
    expect(4, lx_blood_count_at_least(extremes, 4, INT32_MIN));
    puts("PASS: C ABI version, filtered sum/count, empty slice, signed boundaries, trap checks");
    return EXIT_SUCCESS;
}
