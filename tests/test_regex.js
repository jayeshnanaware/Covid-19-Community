/**
 * Automated Node.js Test Runner: Client-Side Regex Validation Parity
 * COVID-19 Information Portal
 * LP-IV: Software Testing and Quality Assurance (STQA)
 *
 * Verifies that JavaScript RegExp rules match the exact test specifications as PHP.
 * Usage: node tests/test_regex.js
 */

const RegexPatterns = {
  name: /^[A-Za-z.'][A-Za-z\s.']{2,49}$/,
  email: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
  phone: /^(?:(?:\+91|91|0)[\s\-]?)?[6-9]\d{9}$/,
  password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=\[\]{}|:;,.]).{8,64}$/,
  aadhaar: /^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}|\d{12})$/,
  pan: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/,
  voter: /^[A-Z]{3}[0-9]{7}$/,
  passport: /^[A-Z]{1}[0-9]{7}$/
};

let total = 0;
let passed = 0;
let failed = 0;

function assert(condition, testName) {
  total++;
  if (condition) {
    passed++;
    console.log(`  [PASS] ${testName}`);
  } else {
    failed++;
    console.error(`  [FAIL] ${testName}`);
  }
}

console.log('=== Running JavaScript Regex Automated Tests (Node.js) ===\n');

// 1. Name Validation
console.log('--- 1. Testing JS Full Name Regex ---');
assert(RegexPatterns.name.test('Rahul Sharma'), 'Valid name Rahul Sharma');
assert(RegexPatterns.name.test('Dr. Priya Patil'), 'Valid name with period Dr. Priya Patil');
assert(RegexPatterns.name.test("John O'Connor"), "Valid name with quote John O'Connor");
assert(!RegexPatterns.name.test('Ab'), 'Rejects < 3 chars');
assert(!RegexPatterns.name.test('John123'), 'Rejects digits in name');
assert(!RegexPatterns.name.test('Rahul@Sharma'), 'Rejects special symbols in name');

// 2. Email Validation
console.log('\n--- 2. Testing JS Email Regex ---');
assert(RegexPatterns.email.test('rahul.sharma@example.com'), 'Valid email standard');
assert(RegexPatterns.email.test('doctor_123@hospital.org.in'), 'Valid email with subdomains');
assert(!RegexPatterns.email.test('plainaddress'), 'Rejects missing @');
assert(!RegexPatterns.email.test('user@domain'), 'Rejects missing TLD');
assert(!RegexPatterns.email.test('user@@site.com'), 'Rejects double @');

// 3. Indian Mobile Validation
console.log('\n--- 3. Testing JS Indian Mobile Regex ---');
assert(RegexPatterns.phone.test('9876543210'), 'Valid 10 digits starting with 9');
assert(RegexPatterns.phone.test('+91 9876543210'), 'Valid with +91 and space');
assert(RegexPatterns.phone.test('09876543210'), 'Valid with 0 trunk prefix');
assert(!RegexPatterns.phone.test('1234567890'), 'Rejects starting with 1');
assert(!RegexPatterns.phone.test('987654321'), 'Rejects 9 digits');
assert(!RegexPatterns.phone.test('98765abcd0'), 'Rejects alphanumeric mobile');

// 4. Password Complexity Validation
console.log('\n--- 4. Testing JS Password Regex ---');
assert(RegexPatterns.password.test('Admin@1234'), 'Valid strong password Admin@1234');
assert(RegexPatterns.password.test('Priya#2026'), 'Valid strong password Priya#2026');
assert(!RegexPatterns.password.test('Short1!'), 'Rejects < 8 chars');
assert(!RegexPatterns.password.test('alllowercase1!'), 'Rejects missing uppercase');
assert(!RegexPatterns.password.test('ALLUPPERCASE1!'), 'Rejects missing lowercase');
assert(!RegexPatterns.password.test('NoNumbersHere!'), 'Rejects missing number');
assert(!RegexPatterns.password.test('NoSpecialChar1'), 'Rejects missing special char');

// 5. Government ID Validation
console.log('\n--- 5. Testing JS Government ID Regex ---');
assert(RegexPatterns.aadhaar.test('1234 5678 9012'), 'Valid Aadhaar with spaces');
assert(RegexPatterns.aadhaar.test('123456789012'), 'Valid Aadhaar 12-digit continuous');
assert(RegexPatterns.pan.test('ABCDE1234F'), 'Valid PAN format');
assert(RegexPatterns.voter.test('ABC1234567'), 'Valid Voter ID format');
assert(RegexPatterns.passport.test('A1234567'), 'Valid Passport format');

console.log('\n============================================================');
console.log(`JS REGEX TESTS COMPLETE: ${passed}/${total} passed (${failed} failed)`);
console.log('============================================================\n');

process.exit(failed === 0 ? 0 : 1);
