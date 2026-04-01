import React from 'react'

const PressureVessel = () => {
  return (
    <>
    <div className="relative h-[calc(100dvh-6rem)] top-20 overflow-hidden bg-secondary">
      <div className="absolute w-1/4 h-60 mx-auto top-1/2 left-0 right-0 transform -translate-y-1/2 flex flex-col justify-center items-center border border-accent">
        <h1 className="font-bold text-3xl">&#10071;</h1>
        <p className="caption mt-8">Content Not Available</p>
        <p className="para-text">Please provide content.</p>
      </div>
    </div>
    
    </>
  )
}

export default PressureVessel