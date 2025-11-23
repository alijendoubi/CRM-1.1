import { render, screen } from '@testing-library/react';
import App from './App';

test('renders app without crashing', () => {
  render(<App />);
  // Basic smoke test to ensure app renders
  expect(document.querySelector('.App')).toBeInTheDocument();
});
