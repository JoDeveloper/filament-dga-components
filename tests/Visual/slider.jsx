import React, { useState } from 'react'
import { createRoot } from 'react-dom/client'
import { Slider } from '@dev-dga/react'

const samples = {
    'edge-proportional': { value: 20, thumbAlignment: 'edge-proportional' },
    edge: { value: 20, thumbAlignment: 'edge' },
    center: { value: 20, thumbAlignment: 'center' },
    cross: { value: [20, 70], preserveThumbOrder: false },
    ordered: { value: [20, 40, 70], step: 2, minStepsBetweenThumbs: 4, preserveThumbOrder: true },
    rtl: { value: 40, dir: 'rtl' },
    inverted: { value: 40, dir: 'rtl', inverted: true },
}

function Example({ name, options }) {
    const [current, set] = useState(options.value)
    return (
        <div data-sample={name}>
            <Slider
                name={name}
                label={name}
                {...options}
                value={current}
                onValueChange={set}
                onValueCommit={(value) => window.commits.push(value)}
            />
        </div>
    )
}

createRoot(document.querySelector('main')).render(
    Object.entries(samples).map(([name, options]) => <Example key={name} name={name} options={options} />),
)
