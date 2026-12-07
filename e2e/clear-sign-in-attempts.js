const { rmSync } = require('node:fs');
const path = require('node:path');

/** Attempts counted by an earlier run would refuse sign-ins in this one */
module.exports = () => {
    for (const app of ['mezzio', 'mvc']) {
        rmSync(path.join(__dirname, '../examples/authentication', app, 'data/sign-in-attempts.sqlite'), { force: true });
    }
};
