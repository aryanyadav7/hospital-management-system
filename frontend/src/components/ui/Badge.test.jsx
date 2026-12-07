
import { render, screen } from '@testing-library/react'
import { describe, it, expect } from 'vitest'
import Badge from './Badge'

describe('Badge Component', () => {
  it('renders children', () => {
    render(<Badge>Active</Badge>)

    expect(screen.getByText('Active')).toBeInTheDocument()
  })

  it('uses default variant', () => {
    render(<Badge>Default</Badge>)

    expect(screen.getByText('Default')).toHaveClass('bg-gray-100')
  })

  it('supports success variant', () => {
    render(<Badge variant="success">Completed</Badge>)

    expect(screen.getByText('Completed')).toHaveClass('bg-green-100')
  })

  it('supports warning variant', () => {
    render(<Badge variant="warning">Pending</Badge>)

    expect(screen.getByText('Pending')).toHaveClass('bg-yellow-100')
  })

  it('supports danger variant', () => {
    render(<Badge variant="danger">Cancelled</Badge>)

    expect(screen.getByText('Cancelled')).toHaveClass('bg-red-100')
  })

  it('supports info variant', () => {
    render(<Badge variant="info">Information</Badge>)

    expect(screen.getByText('Information')).toHaveClass('bg-blue-100')
  })

  it('falls back to default for an unknown variant', () => {
    render(<Badge variant="unknown">Unknown</Badge>)

    expect(screen.getByText('Unknown')).toHaveClass('bg-gray-100')
  })

  it('supports custom className', () => {
    render(<Badge className="custom-class">Custom</Badge>)

    expect(screen.getByText('Custom')).toHaveClass('custom-class')
  })
})
