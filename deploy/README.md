# Hosting

The two demo applications run in one container on Fly.io. FrankenPHP (Caddy with PHP built in) picks the application from the hostname: `mezzio.<domain>` and `mvc.<domain>`. The documentation is built by CI and published on GitHub Pages.

Nothing deploys until the one-time setup below is done.

## One-time setup

1. Install `flyctl` and run `fly auth login`.
2. Create the app: `fly apps create practical-code`, or pick another name and change `app` in `fly.toml`.
3. Check `primary_region` in `fly.toml`.
4. Deploy once by hand to see it work: `fly deploy --ha=false`.
5. Add the hostnames and certificates:
   ```bash
   fly certs add mezzio.practical-code.dev
   fly certs add mvc.practical-code.dev
   ```
   Each command prints the DNS records to create. If `fly ips list` shows shared IPs only, allocate dedicated ones first with `fly ips allocate-v4` and `fly ips allocate-v6`.
6. Create a deploy token with `fly tokens create deploy` and save it as the repository secret `FLY_API_TOKEN`.
7. Set the repository variable `FLY_DEPLOY` to `true`. The workflow in `.github/workflows/deploy.yml` then deploys each commit on `main` whose CI run passed.

## Documentation

1. In the repository settings, under Pages, set the source to GitHub Actions and the custom domain to `practical-code.dev`.
2. Add the DNS records GitHub lists for an apex domain.
3. Tick "Enforce HTTPS" once the certificate is ready.

## Things to know

- Run one machine. Sessions (CSRF tokens, flash messages) are files on the machine, so a second machine would reject some submissions. `fly deploy --ha=false` keeps it to one. To scale out, move the sessions to a signed cookie or a shared store first.
- A deploy or restart clears the sessions. A visitor in the middle of a form is asked to submit again.
- `deploy/php.ini` turns errors off, marks the session cookie secure and caps uploads at 2 MB. The demos keep no data, and uploaded files are thrown away.
- Try the image locally with `docker build -t demos . && docker run --rm -p 8080:8080 demos`, then open http://mezzio.localhost:8080/contact. The secure cookie flag stops sessions on plain HTTP in some browsers, so forms may show a "submit again" message there. Run it behind HTTPS, or set `session.cookie_secure = 0` for a local try.
- Rate limiting is not set up. Fly's proxy absorbs simple floods, and the demos do no expensive work.
