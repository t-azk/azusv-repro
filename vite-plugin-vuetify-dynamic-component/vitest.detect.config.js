import { mergeConfig } from 'vite';
import base from './vite.config.js';
export default mergeConfig(base, { test: { setupFiles: ['./test/setup.js'], include: ['test/detect.test.js'] } });
