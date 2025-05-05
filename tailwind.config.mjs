import { join } from 'path'

export default {
  content: [
    join(__dirname, 'resources/views/**/*.blade.php'),
    join(__dirname, 'resources/js/**/*.vue'),
    join(__dirname, 'resources/js/**/*.js'),
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}