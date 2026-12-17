import assert from 'node:assert/strict';
import { test } from 'node:test';
import { annualCost } from '../resources/js/work-cost.js';

test('annual labor cost includes the full team and uses unrounded hours', () => {
    assert.deepEqual(annualCost({ people: 5, minutes: 30, days: 250, rate: 35 }), { time: 625, cost: 21875 });
    assert.deepEqual(annualCost({ people: 1, minutes: 1, days: 1, rate: 60 }), { time: 1 / 60, cost: 1 });
    assert.deepEqual(annualCost({ people: 100, minutes: 480, days: 366, rate: 500 }), { time: 292800, cost: 146400000 });
});
