import { useState, useEffect } from "react";

function GetViewportSizeOnResize(): [number, number] {
    const [viewportSize, setViewportSize] = useState<[number, number]>([0, 0]);
 
    useEffect(() => {
        const handleResize = () => {
            setViewportSize([window.innerWidth, window.innerHeight]); 
        };

        window.addEventListener("resize", handleResize);

        return () => {
            window.removeEventListener("resize", handleResize);
        }
    }, []);

    return viewportSize;
}

export default function ViewPortSize() {
    const [width, height] = GetViewportSizeOnResize();

    return (
        <div className="flex gap-2">
            <div>Width: {width}px</div>
            <div>Height: {height}px</div>
        </div>
    );
}