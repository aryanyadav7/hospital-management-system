
import { render, screen } from '@testing-library/react'
import { describe, it, expect } from 'vitest'
import Card from './Card'

describe('Card Component', () => {
  it('renders children', () => {
    render(<Card>Card Content</Card>)

    expect(screen.getByText('Card Content')).toBeInTheDocument()
  })

  it('renders title', () => {
    render(<Card title="Patient Details">Content</Card>)

    expect(
      screen.getByRole('heading', { name: 'Patient Details' })
    ).toBeInTheDocument()
  })

  it('renders description', () => {
    render(
      <Card description="Patient information">
        Content
      </Card>
    )

    expect(screen.getByText('Patient information')).toBeInTheDocument()
  })

  it('renders title and description together', () => {
    render(
      <Card title="Patients" description="Manage patients">
        Content
      </Card>
    )

    expect(screen.getByText('Patients')).toBeInTheDocument()
    expect(screen.getByText('Manage patients')).toBeInTheDocument()
  })

  it('supports custom className', () => {
    const { container } = render(
      <Card className="custom-card">Content</Card>
    )

    expect(container.firstChild).toHaveClass('custom-card')
  })

  it('renders without a title or description', () => {
    const { container } = render(<Card>Content</Card>)

    expect(container.querySelector('h3')).not.toBeInTheDocument()
    expect(container.querySelector('p')).not.toBeInTheDocument()
  })
})
