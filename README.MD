# Pwned Password Check

This Elgg 7 plugin warns users after a successful password sign-in if their password appears in Have I Been Pwned. It also rejects passwords found in the breach data during registration, password resets, and account password changes.

The lookup sends the first five characters of the password’s SHA-1 hash and compares the remaining characters locally. Account actions continue if the lookup service is unavailable.
