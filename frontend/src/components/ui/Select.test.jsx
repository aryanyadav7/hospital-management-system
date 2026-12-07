
import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { describe, it, expect, vi } from 'vitest'
import Select from './Select'

describe('Select Component', () => {
  const options = [
    { value: 'male', label: 'Male' },
    { value: 'female', label: 'Female' },
  ]

  it('renders label and options', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
      />
    )

    expect(screen.getByLabelText('Gender')).toBeInTheDocument()
    expect(screen.getByRole('option', { name: 'Male' })).toBeInTheDocument()
    expect(screen.getByRole('option', { name: 'Female' })).toBeInTheDocument()
  })

  it('renders placeholder', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
      />
    )

    expect(
      screen.getByRole('option', { name: 'Select an option' })
    ).toBeInTheDocument()
  })

  it('shows selected value', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value="male"
        onChange={() => {}}
        options={options}
      />
    )

    expect(screen.getByLabelText('Gender')).toHaveValue('male')
  })

  
    it('calls onChange when selection changes', async () => {
    const user = userEvent.setup()

    const handleChange = vi.fn((event) => event.target.value)

    render(
        <Select
        label="Gender"
        name="gender"
        value=""
        onChange={handleChange}
        options={options}
        />
    )

    await user.selectOptions(
        screen.getByLabelText('Gender'),
        'female'
    )

    expect(handleChange).toHaveBeenCalledTimes(1)

    expect(handleChange.mock.results[0].value).toBe('female')
    })


  it('supports required attribute', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
        required
      />
    )

    expect(screen.getByLabelText(/Gender/)).toBeRequired()
  })

  it('supports disabled state', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
        disabled
      />
    )

    expect(screen.getByLabelText('Gender')).toBeDisabled()
  })

  it('displays validation error', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
        error="Please select a gender"
      />
    )

    expect(screen.getByText('Please select a gender')).toBeInTheDocument()
    expect(screen.getByLabelText('Gender')).toHaveAttribute(
      'aria-invalid',
      'true'
    )
  })

  it('supports custom placeholder', () => {
    render(
      <Select
        label="Gender"
        name="gender"
        value=""
        onChange={() => {}}
        options={options}
        placeholder="Choose gender"
      />
    )

    expect(
      screen.getByRole('option', { name: 'Choose gender' })
    ).toBeInTheDocument()
  })
})
