
import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, it, expect, vi } from 'vitest'
import Input from './Input'

describe('Input Component', () => {
  it('renders input with label', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={() => {}}
      />
    )

    expect(screen.getByLabelText('Patient Name')).toBeInTheDocument()
  })

  it('renders with default text type', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={() => {}}
      />
    )

    expect(screen.getByLabelText('Patient Name')).toHaveAttribute(
      'type',
      'text'
    )
  })

  it('supports custom input type', () => {
    render(
      <Input
        label="Email"
        name="email"
        type="email"
        value=""
        onChange={() => {}}
      />
    )

    expect(screen.getByLabelText('Email')).toHaveAttribute(
      'type',
      'email'
    )
  })

  it('displays the provided value', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value="John Smith"
        onChange={() => {}}
      />
    )

    expect(screen.getByLabelText('Patient Name')).toHaveValue('John Smith')
  })

  it('calls onChange when the user types', async () => {
    const user = userEvent.setup()
    const handleChange = vi.fn()

    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={handleChange}
      />
    )

    await user.type(screen.getByLabelText('Patient Name'), 'John')

    expect(handleChange).toHaveBeenCalled()
  })

  it('supports placeholder', () => {
    render(
      <Input
        label="Email"
        name="email"
        value=""
        onChange={() => {}}
        placeholder="Enter your email"
      />
    )

    expect(screen.getByPlaceholderText('Enter your email')).toBeInTheDocument()
  })

  it('supports required attribute', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={() => {}}
        required
      />
    )

    expect(screen.getByLabelText(/Patient Name/)).toBeRequired()
  })

  it('supports disabled state', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={() => {}}
        disabled
      />
    )

    expect(screen.getByLabelText('Patient Name')).toBeDisabled()
  })

  it('displays validation error', () => {
    render(
      <Input
        label="Email"
        name="email"
        value=""
        onChange={() => {}}
        error="Please enter a valid email"
      />
    )

    expect(
      screen.getByText('Please enter a valid email')
    ).toBeInTheDocument()

    expect(screen.getByLabelText('Email')).toHaveAttribute(
      'aria-invalid',
      'true'
    )
  })

  it('supports custom className', () => {
    render(
      <Input
        label="Patient Name"
        name="name"
        value=""
        onChange={() => {}}
        className="custom-input"
      />
    )

    expect(screen.getByLabelText('Patient Name')).toHaveClass('custom-input')
  })

  it('renders without a label', () => {
    render(
      <Input
        name="search"
        value=""
        onChange={() => {}}
        placeholder="Search"
      />
    )

    expect(screen.getByPlaceholderText('Search')).toBeInTheDocument()
  })
})

