# Agent Coding Rules

## Intention-Revealing

Every code line must reveal its intent with **explicit** (not hidden) concepts.

## Single Source of Truth

Every implemented rule must be **expressed** only **once** through the entire codebase.

## No unnecessary code

Every introduced piece of production/test code must be **a bare-required minimum** to achieve the goal.

## Comments

Achieve clarity primarily with Intention-Revealing Interfaces, not with comments.

### Complete, not repeat

Doc-comments must be justifiable against the question: does it **clarify** the intent impossible to be revealed in code?

### Specific

Never put comment on a class/method that would better fit **on a specific line** of the code.

### Concise

Comments that are kept should be a /caveman - crisp explanation of the intent.
