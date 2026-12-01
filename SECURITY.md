# Security Policy

Thank you for helping keep Clinical Trial Watcher and its users safe.

## Supported versions

Security fixes are made on the `main` branch. Older tags do not receive
backported fixes. If you can, check whether the problem still exists on the
latest `main` before reporting it. If you can't check, report it anyway.

## Reporting a vulnerability

**Do not put vulnerability details in a public issue, pull request or
discussion.**

1. Open the repository's
   [private vulnerability report form](https://github.com/czarist/clinical-trial-watcher/security/advisories/new).
2. If the form is not available,
   [open an issue](https://github.com/czarist/clinical-trial-watcher/issues/new)
   that only asks for a private contact channel. Leave out the affected
   feature, the steps to reproduce and any other details. Wait for a private
   channel before sharing them.

### What to include

- The affected commit or tag, and the route, command or file involved.
- Steps to reproduce the problem, with a minimal proof of concept if you have
  one.
- What an attacker could do, and what access they would need (none, a regular
  account, a team member or an administrator).
- Any relevant configuration and, if you have one, a suggested fix.

Remove passwords, tokens, API keys and personal data from logs and screenshots.
If you found an exposed secret, say where it is, but do not use it or include
its value.

A partial report is still useful. You don't need a fix or a severity score.

## Scope

Examples of what to report:

- Bypassing login, permissions or ownership checks, including access to another
  user's account, saved searches or alerts, or to another team's data.
- Problems with JWTs, password resets, email confirmation or team invitations.
- Injection, cross-site scripting (XSS), or server-side request forgery (SSRF),
  including through imported registry data.
- Forged Stripe webhooks, or access to paid features without a valid plan.
- Passwords, tokens, API keys or private data exposed in responses, logs, AI
  provider requests or the repository.
- A vulnerable dependency that can be exploited through this project.

The following are usually not vulnerabilities in this project:

- The seeded administrator account used as documented for **local development
  only**. Never use its credentials on a public deployment. A way to exploit
  them in a correctly configured deployment is in scope.
- Automated scanner results, missing headers or outdated dependencies with no
  demonstrated security impact.
- Vulnerabilities in third-party services, such as clinical trial registries,
  Stripe, AI providers or GitHub. Report those to the service. Problems in how
  this project uses them are in scope.
- Incorrect or outdated study data with no security impact. If this project
  imported or displayed it incorrectly, open a regular issue without personal
  data. If the source record is wrong, contact the registry.

Not sure whether something is in scope? Report it privately.

## Testing safely

- Use your own local installation, test accounts and synthetic data. Use Stripe
  test mode for billing tests.
- Do not test deployments run by other people without their permission.
- Do not test or overload the clinical trial registries or other third-party
  services. This policy does not authorize testing them.
- Do not run denial-of-service, spam or social engineering attacks.
- If you come across someone else's data, stop. Do not save, change or share
  it, and report what happened privately without including the data.

## What happens next

The maintainer will review the report, ask for more information if needed and
tell you whether it is accepted. If it is, the maintainer will work with you on
the fix and on when to publish the details. Please keep them private until you
have agreed on a date. Tell us if you want to be credited and what name to use.

Response and fix times are not guaranteed, and there is no bug bounty program.
