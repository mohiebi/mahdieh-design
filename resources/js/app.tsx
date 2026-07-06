import '../css/app.css';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { MotionConfig } from 'framer-motion';
import type { ComponentType } from 'react';

createInertiaApp({
  title: (title) => (title ? `${title} - Mahdieh` : 'Mahdieh'),
  resolve: (name) =>
    resolvePageComponent(
      `./pages/${name}.tsx`,
      import.meta.glob('./pages/**/*.tsx'),
    ) as Promise<ComponentType>,
  withApp: (app) => <MotionConfig reducedMotion="user">{app}</MotionConfig>,
});
