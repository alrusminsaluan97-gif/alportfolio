// Vercel configuration for deploying this PHP app
// Uses the official PHP runtime and serves static files from /public
module.exports = {
  version: 2,
  builds: [
    { src: "index.php", use: "@vercel/php" },
    { src: "public/**/*", use: "@vercel/static" }
  ],
  routes: [
    { src: "^/assets/(.*)$", dest: "/public/assets/$1" },
    { src: "^/(.*)$", dest: "/index.php" }
  ]
};
